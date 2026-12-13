<?php
/** AJAX #4: Dekanatga aloqa xabarini asinxron yuborish (POST) -> JSON */
require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_tekshir()) json_javob(['ok' => false, 'xabar' => 'Xavfsizlik tokeni noto\'g\'ri.'], 403);

$ism   = post('ism');
$email = mb_strtolower(post('email'));
$mavzu = mb_substr(post('mavzu'), 0, 100);
$xabar = mb_substr(post('xabar'), 0, 500);

$x = [];
if ($m = v_ism($ism)) $x[] = $m;
if ($m = v_email($email)) $x[] = $m;
if (mb_strlen($mavzu) < 3) $x[] = 'Mavzu kamida 3 belgi bo\'lsin.';
if (mb_strlen($xabar) < 10) $x[] = 'Xabar kamida 10 belgi bo\'lsin.';
if ($x) json_javob(['ok' => false, 'xabar' => implode(' ', $x)], 422);

db()->prepare('INSERT INTO xabarlar (ism, email, mavzu, xabar, yaratilgan) VALUES (?,?,?,?,?)')
    ->execute([$ism, $email, $mavzu, $xabar, date('Y-m-d H:i:s')]);
$id = db()->lastInsertId();
json_javob(['ok' => true, 'xabar' => "Murojaatingiz (#$id) dekanatga muvaffaqiyatli yuborildi!"]);
