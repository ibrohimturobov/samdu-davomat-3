<?php
require_once __DIR__ . '/includes/functions.php';
$adminRejim = $adminRejim ?? false;
$root = $root ?? '';
$sarlavha = $adminRejim ? 'Dekanat (Admin) kirish' : 'Tizimga kirish';

$u = joriy_foydalanuvchi();
if ($u && (!$adminRejim || $u['rol'] === 'admin')) yonaltir($adminRejim ? 'index.php' : 'profil.php');

$xato = '';
$email = '';
$qaytish = get('qaytish');
if (!preg_match('~^[a-z_]+\.php(\?[\w=&%.-]*)?$~i', $qaytish)) $qaytish = '';

$_SESSION['urinish'] = $_SESSION['urinish'] ?? ['soni' => 0, 'vaqt' => 0];
$blok = $_SESSION['urinish']['soni'] >= 5 && time() - $_SESSION['urinish']['vaqt'] < 60;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_strtolower(post('email'));
    $parol = (string)($_POST['parol'] ?? '');
    if ($blok) {
        $xato = "Ko'p xato urinish. 1 daqiqadan keyin urining.";
    } elseif (!csrf_tekshir()) {
        $xato = "Xavfsizlik tokeni noto'g'ri.";
    } elseif (v_email($email) || $parol === '') {
        $xato = "Pochta va parolni to'g'ri kiriting.";
    } else {
        $st = db()->prepare('SELECT id, ism, parol_hash, rol FROM foydalanuvchilar WHERE email = ?');
        $st->execute([$email]);
        $foyd = $st->fetch();
        if ($foyd && password_verify($parol, $foyd['parol_hash'])) {
            if ($adminRejim && $foyd['rol'] !== 'admin') {
                $xato = "Sizda dekanat (admin) huquqi yo'q.";
            } else {
                $_SESSION['urinish'] = ['soni' => 0, 'vaqt' => 0];
                kirish_qil($foyd, !empty($_POST['eslab']));
                flash('Xush kelibsiz, ' . $foyd['ism'] . '!', 'ok');
                if ($adminRejim) yonaltir('index.php');
                yonaltir($qaytish ?: ($foyd['rol'] === 'admin' ? 'admin/index.php' : 'profil.php'));
            }
        } else {
            $_SESSION['urinish']['soni']++;
            $_SESSION['urinish']['vaqt'] = time();
            $xato = "Elektron pochta yoki parol noto'g'ri.";
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="auth-quti">
  <h1><?= $adminRejim ? '🔐 Dekanat (Admin) paneliga kirish' : 'Tizimga kirish' ?></h1>
  <?php if ($xato): ?><div class="flash flash-xato"><?= e($xato) ?></div><?php endif; ?>
  <section>
    <form method="post" novalidate>
      <?= csrf_input() ?>
      <label for="email">Elektron pochta</label>
      <input type="email" id="email" name="email" value="<?= e($email) ?>" required data-qoida="email">
      <label for="parol">Parol</label>
      <div class="parol-quti">
        <input type="password" id="parol" name="parol" required data-qoida="majburiy">
        <button type="button" class="parol-korsat" data-maqsad="parol">👁</button>
      </div>
      <label class="inline-lbl" style="margin-top:12px"><input type="checkbox" name="eslab" value="1"> Meni eslab qol (<?= ESLAB_KUN ?> kun, kuki orqali)</label>
      <button type="submit">Kirish</button>
      <?php if (!$adminRejim): ?><p>Akkauntingiz yo'qmi? <a href="register.php">Ro'yxatdan o'ting</a></p><?php endif; ?>
      <p class="demo-info">Demo: <?= $adminRejim ? 'ibrohimturobov2005@gmail.com / Admin123' : 'talaba@samdu.uz / Talaba123' ?></p>
    </form>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
