<?php
/** AJAX #2: Admin panelda talaba kunlik davomatini (+ -> - -> s -> +) yangilash (POST) -> JSON */
require_once dirname(__DIR__) . '/includes/sorovlar.php';

$admin = joriy_foydalanuvchi();
if (!$admin || $admin['rol'] !== 'admin') json_javob(['ok' => false, 'xabar' => 'Faqat dekanat (admin) uchun.'], 403);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_tekshir()) json_javob(['ok' => false, 'xabar' => 'CSRF token noto\'g\'ri.'], 403);

$id  = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
$kun = post('kun');
if (!array_key_exists($kun, KUNLAR)) json_javob(['ok' => false, 'xabar' => 'Noto\'g\'ri kun.'], 422);

$st = db()->prepare('SELECT * FROM davomat WHERE id = ?');
$st->execute([$id]);
$row = $st->fetch();
if (!$row) json_javob(['ok' => false, 'xabar' => 'Yozuv topilmadi.'], 404);

$ketma = ['+' => '-', '-' => 's', 's' => '+'];
$yangi = $ketma[$row[$kun]] ?? '+';
db()->prepare("UPDATE davomat SET $kun = ? WHERE id = ?")->execute([$yangi, $id]);
$row[$kun] = $yangi;
$foiz = davomat_foiz($row);

json_javob(['ok' => true, 'qiymat' => $yangi, 'belgi' => $yangi === '+' ? '+' : ($yangi === 's' ? 'S' : '−'), 'foiz' => $foiz, 'xabar' => "{$row['talaba_ism']} (" . KUNLAR[$kun] . ") yangilandi."]);
