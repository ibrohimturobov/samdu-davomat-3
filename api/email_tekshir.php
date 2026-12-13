<?php
/** AJAX #3: Ro'yxatdan o'tishda pochta bandligini tekshirish (GET) -> JSON */
require_once dirname(__DIR__) . '/includes/functions.php';

$email = mb_strtolower(get('email'));
if ($m = v_email($email)) json_javob(['ok' => false, 'band' => null, 'xabar' => $m]);

$st = db()->prepare('SELECT 1 FROM foydalanuvchilar WHERE email = ?');
$st->execute([$email]);
$band = (bool)$st->fetchColumn();
json_javob([
    'ok'    => true,
    'band'  => $band,
    'xabar' => $band ? '✖ Bu pochta band, tizimga kiring yoki boshqa pochta kiriting.' : '✔ Pochta bo\'sh, foydalanish mumkin.',
]);
