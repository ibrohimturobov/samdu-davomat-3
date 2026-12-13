<?php
/**
 * Ma'lumotlar bazasidan turli SQL so'rovlar bilan ma'lumot chiqarish (7-talab):
 * WHERE, LIKE, ORDER BY, JOIN, COUNT/SUM, GROUP BY.
 */
require_once __DIR__ . '/functions.php';

function guruhlar_ol(string $q = '', string $kurs = ''): array
{
    $sql = 'SELECT g.*, (SELECT COUNT(*) FROM davomat d WHERE d.guruh_id = g.id) AS qayd_soni FROM guruhlar g WHERE 1=1';
    $p = [];
    if ($q !== '') {
        $sql .= ' AND (g.nomi LIKE ? OR g.yonalish LIKE ? OR g.kurator LIKE ?)';
        array_push($p, "%$q%", "%$q%", "%$q%");
    }
    if (in_array($kurs, ['1', '2', '3', '4'], true)) {
        $sql .= ' AND g.kurs = ?';
        $p[] = (int)$kurs;
    }
    $st = db()->prepare($sql . ' ORDER BY g.kurs ASC, g.nomi ASC');
    $st->execute($p);
    return $st->fetchAll();
}

function davomat_qidir(int $guruhId = 0, string $q = '', string $saralash = 'ism'): array
{
    $sql = 'SELECT d.*, g.nomi AS guruh_nomi, g.yonalish FROM davomat d JOIN guruhlar g ON g.id = d.guruh_id WHERE 1=1';
    $p = [];
    if ($guruhId > 0) {
        $sql .= ' AND d.guruh_id = ?';
        $p[] = $guruhId;
    }
    if ($q !== '') {
        $sql .= ' AND (d.talaba_ism LIKE ? OR g.nomi LIKE ?)';
        array_push($p, "%$q%", "%$q%");
    }
    $tartib = ['ism' => 'd.talaba_ism ASC', 'guruh' => 'g.nomi ASC, d.talaba_ism ASC'][$saralash] ?? 'd.talaba_ism ASC';
    $st = db()->prepare("$sql ORDER BY $tartib");
    $st->execute($p);
    return $st->fetchAll();
}

function davomat_foiz(array $r): int
{
    $keldi = 0;
    foreach (array_keys(KUNLAR) as $k) {
        if (($r[$k] ?? '') === '+') $keldi++;
    }
    return (int)round($keldi / 5 * 100);
}

function guruhlar_statistikasi(): array
{
    return db()->query("SELECT g.nomi, g.yonalish, COUNT(d.id) AS talaba_soni,
        SUM((CASE WHEN d.dushanba='+' THEN 1 ELSE 0 END) + (CASE WHEN d.seshanba='+' THEN 1 ELSE 0 END)
          + (CASE WHEN d.chorshanba='+' THEN 1 ELSE 0 END) + (CASE WHEN d.payshanba='+' THEN 1 ELSE 0 END)
          + (CASE WHEN d.juma='+' THEN 1 ELSE 0 END)) AS kelgan_dars
        FROM guruhlar g LEFT JOIN davomat d ON d.guruh_id = g.id
        GROUP BY g.id, g.nomi, g.yonalish ORDER BY g.nomi")->fetchAll();
}

function umumiy_statistika(): array
{
    $pdo = db();
    return [
        'guruhlar'   => (int)$pdo->query('SELECT COUNT(*) FROM guruhlar')->fetchColumn(),
        'talabalar'  => (int)$pdo->query('SELECT COUNT(*) FROM davomat')->fetchColumn(),
        'arizalar'   => (int)$pdo->query('SELECT COUNT(*) FROM arizalar')->fetchColumn(),
        'kutilmoqda' => (int)$pdo->query("SELECT COUNT(*) FROM arizalar WHERE holat = 'kutilmoqda'")->fetchColumn(),
        'xabarlar'   => (int)$pdo->query('SELECT COUNT(*) FROM xabarlar')->fetchColumn(),
        'foyd'       => (int)$pdo->query('SELECT COUNT(*) FROM foydalanuvchilar')->fetchColumn(),
    ];
}
