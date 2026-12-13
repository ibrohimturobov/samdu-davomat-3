<?php
/** AJAX #6: Admin amallari (holat UPDATE, yozuv DELETE, jonli statistika GET) -> JSON */
require_once dirname(__DIR__) . '/includes/sorovlar.php';

$admin = joriy_foydalanuvchi();
if (!$admin || $admin['rol'] !== 'admin') json_javob(['ok' => false, 'xabar' => 'Faqat administrator uchun.'], 403);

$amal = $_SERVER['REQUEST_METHOD'] === 'GET' ? get('amal') : post('amal');
if ($amal === 'statistika') {
    json_javob(['ok' => true, 'stat' => umumiy_statistika(), 'vaqt' => date('H:i:s')]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_tekshir()) json_javob(['ok' => false, 'xabar' => 'CSRF token noto\'g\'ri.'], 403);
$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
$pdo = db();

switch ($amal) {
    case 'ariza_holat':
        $holat = post('holat');
        if (!isset(ARIZA_HOLAT[$holat])) json_javob(['ok' => false, 'xabar' => 'Noto\'g\'ri holat.'], 422);
        $pdo->prepare('UPDATE arizalar SET holat = ? WHERE id = ?')->execute([$holat, $id]);
        json_javob(['ok' => true, 'xabar' => "Ariza #$id holati: " . ARIZA_HOLAT[$holat]]);

    case 'ariza_ochir':
        $st = $pdo->prepare('DELETE FROM arizalar WHERE id = ?');
        $st->execute([$id]);
        json_javob(['ok' => $st->rowCount() > 0, 'xabar' => $st->rowCount() ? "Ariza #$id o'chirildi." : 'Topilmadi.']);

    case 'davomat_ochir':
        $st = $pdo->prepare('DELETE FROM davomat WHERE id = ?');
        $st->execute([$id]);
        json_javob(['ok' => $st->rowCount() > 0, 'xabar' => $st->rowCount() ? "Talaba qaydi #$id o'chirildi." : 'Topilmadi.']);

    case 'xabar_ochir':
        $st = $pdo->prepare('DELETE FROM xabarlar WHERE id = ?');
        $st->execute([$id]);
        json_javob(['ok' => $st->rowCount() > 0, 'xabar' => $st->rowCount() ? "Xabar #$id o'chirildi." : 'Topilmadi.']);
}
json_javob(['ok' => false, 'xabar' => 'Noma\'lum amal.'], 400);
