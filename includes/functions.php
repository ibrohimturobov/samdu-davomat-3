<?php
/**
 * Umumiy funksiyalar: sessiya, XSS/CSRF himoya, validatsiya, autentifikatsiya.
 */
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                      || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
    ]);
    session_name('SAMDU_SID');
    session_start();
}

/* ===================== XSS & TOZALASH ===================== */
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
function tozala($v): string
{
    $v = is_string($v) ? $v : '';
    $v = strip_tags($v);
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);
    return trim($v);
}
function post(string $k): string { return tozala($_POST[$k] ?? ''); }
function get(string $k): string  { return tozala($_GET[$k] ?? ''); }

/* ===================== CSRF ===================== */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_input(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_tekshir(): bool
{
    $t = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($t) && hash_equals(csrf_token(), $t);
}

/* ===================== VALIDATSIYA ===================== */
function v_ism(string $s): ?string
{
    if ($s === '') return 'F.I.Sh. kiritilishi shart.';
    if (mb_strlen($s) < 3 || mb_strlen($s) > 80) return "F.I.Sh. 3 dan 80 tagacha belgidan iborat bo'lishi kerak.";
    if (!preg_match("/^[\p{L}\s'`ʻʼ.\-]+$/u", $s)) return "Ismda faqat harflar, bo'sh joy va apostrof bo'lishi mumkin.";
    return null;
}
function v_email(string $s): ?string
{
    if ($s === '') return 'Elektron pochta kiritilishi shart.';
    if (mb_strlen($s) > 120 || !filter_var($s, FILTER_VALIDATE_EMAIL)) return "Elektron pochta formati noto'g'ri.";
    return null;
}
function v_parol(string $s): ?string
{
    if (strlen($s) < 8) return "Parol kamida 8 ta belgidan iborat bo'lishi kerak.";
    if (!preg_match('/[A-Za-z]/', $s) || !preg_match('/\d/', $s)) return "Parolda kamida bitta harf va bitta raqam bo'lishi kerak.";
    return null;
}
function v_sana(string $s): ?string
{
    $d = DateTime::createFromFormat('Y-m-d', $s);
    if (!$d || $d->format('Y-m-d') !== $s) return "Sana noto'g'ri kiritilgan.";
    $min = (new DateTime('today'))->modify('-60 days');
    $max = (new DateTime('today'))->modify('+30 days');
    if ($d < $min || $d > $max) return "Sana oxirgi 60 kun va keyingi 30 kun oralig'ida bo'lishi kerak.";
    return null;
}
function v_son($s, int $min, int $max, string $nomi): ?string
{
    if (filter_var($s, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]) === false) {
        return "$nomi $min dan $max gacha butun son bo'lishi kerak.";
    }
    return null;
}

/* ===================== AUTENTIFIKATSIYA (SESSIYA + KUKI) ===================== */
function joriy_foydalanuvchi(): ?array
{
    static $u = false;
    if ($u !== false) return $u;
    $u = null;
    if (!empty($_SESSION['user_id'])) {
        $st = db()->prepare('SELECT id, ism, email, guruh, rol, yaratilgan FROM foydalanuvchilar WHERE id = ?');
        $st->execute([$_SESSION['user_id']]);
        $u = $st->fetch() ?: null;
    } elseif (!empty($_COOKIE['eslab'])) {
        $q = explode(':', $_COOKIE['eslab'], 2);
        if (count($q) === 2 && ctype_digit($q[0])) {
            $st = db()->prepare('SELECT id, ism, email, guruh, rol, yaratilgan, eslab_token FROM foydalanuvchilar WHERE id = ?');
            $st->execute([(int)$q[0]]);
            $row = $st->fetch();
            if ($row && $row['eslab_token'] && hash_equals($row['eslab_token'], hash('sha256', $q[1]))) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$row['id'];
                unset($row['eslab_token']);
                $u = $row;
            } else {
                setcookie('eslab', '', time() - 3600, '/');
            }
        }
    }
    return $u;
}

function kirish_qil(array $u, bool $eslab = false): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$u['id'];
    $_SESSION['kirgan_vaqt'] = date('Y-m-d H:i:s');
    if ($eslab) {
        $token = bin2hex(random_bytes(32));
        db()->prepare('UPDATE foydalanuvchilar SET eslab_token = ? WHERE id = ?')
            ->execute([hash('sha256', $token), $u['id']]);
        setcookie('eslab', $u['id'] . ':' . $token, [
            'expires'  => time() + 86400 * ESLAB_KUN,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

function chiqish_qil(): void
{
    if (!empty($_SESSION['user_id'])) {
        db()->prepare('UPDATE foydalanuvchilar SET eslab_token = NULL WHERE id = ?')->execute([$_SESSION['user_id']]);
    }
    setcookie('eslab', '', time() - 3600, '/');
    $_SESSION = [];
    session_destroy();
}

function login_talab(): array
{
    $u = joriy_foydalanuvchi();
    if (!$u) {
        flash("Bu sahifani ko'rish uchun tizimga kiring.", 'xato');
        yonaltir('login.php?qaytish=' . urlencode(basename($_SERVER['REQUEST_URI'] ?? '')));
    }
    return $u;
}

function admin_talab(): array
{
    $u = joriy_foydalanuvchi();
    if (!$u || $u['rol'] !== 'admin') {
        flash("Admin (dekanat) paneliga kirish uchun administrator sifatida avtorizatsiyadan o'ting.", 'xato');
        yonaltir('login.php');
    }
    return $u;
}

/* ===================== YORDAMCHI ===================== */
function flash(?string $xabar = null, string $tur = 'ok')
{
    if ($xabar !== null) {
        $_SESSION['flash'][] = ['xabar' => $xabar, 'tur' => $tur];
        return null;
    }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}
function json_javob(array $data, int $kod = 200): void
{
    http_response_code($kod);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function yonaltir(string $url): void
{
    header('Location: ' . $url);
    exit;
}
function xato(array $xatolar, string $maydon): string
{
    return isset($xatolar[$maydon]) ? '<small class="xato-matn">' . e($xatolar[$maydon]) . '</small>' : '';
}

const SABABLAR = ['kasal' => 'Kasallik', 'oila' => 'Oilaviy sabab', 'boshqa' => 'Boshqa sabab'];
const ARIZA_HOLAT = ['kutilmoqda' => 'Kutilmoqda', 'tasdiqlangan' => 'Tasdiqlangan', 'rad' => 'Rad etilgan'];
const KUNLAR = ['dushanba' => 'Dushanba', 'seshanba' => 'Seshanba', 'chorshanba' => 'Chorshanba', 'payshanba' => 'Payshanba', 'juma' => 'Juma'];

function belgi_html(string $b): string
{
    if ($b === '+') return '<span class="ha">+</span>';
    if ($b === 's') return '<span class="sababli">S</span>';
    return '<span class="yoq">−</span>';
}

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
