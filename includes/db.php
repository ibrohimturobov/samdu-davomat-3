<?php
/**
 * Ma'lumotlar bazasiga ulanish (PDO) va jadvallarni yaratish.
 * Barcha so'rovlar prepared statements orqali bajariladi (SQL injection himoyasi).
 */
require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    if (DB_DRIVER === 'sqlite') {
        $yangi = !file_exists(SQLITE_PATH);
        if (!is_dir(dirname(SQLITE_PATH))) mkdir(dirname(SQLITE_PATH), 0775, true);
        $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, $opts);
        $pdo->exec('PRAGMA foreign_keys = ON');
        if ($yangi) bazani_yaratish($pdo, 'sqlite');
    } else {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
        try { $pdo->query('SELECT 1 FROM guruhlar LIMIT 1'); }
        catch (PDOException $e) { bazani_yaratish($pdo, 'mysql'); }
    }
    return $pdo;
}

function bazani_yaratish(PDO $pdo, string $driver = 'sqlite'): void
{
    $id  = $driver === 'mysql' ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $end = $driver === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';

    $jadvallar = [
        "CREATE TABLE IF NOT EXISTS foydalanuvchilar (
            id $id,
            ism VARCHAR(80) NOT NULL,
            email VARCHAR(120) NOT NULL UNIQUE,
            guruh VARCHAR(20) DEFAULT 'DI-101',
            parol_hash VARCHAR(255) NOT NULL,
            rol VARCHAR(12) NOT NULL DEFAULT 'student',
            eslab_token VARCHAR(64) DEFAULT NULL,
            yaratilgan DATETIME NOT NULL
        )$end",
        "CREATE TABLE IF NOT EXISTS guruhlar (
            id $id,
            nomi VARCHAR(20) NOT NULL UNIQUE,
            yonalish VARCHAR(80) NOT NULL,
            kurs INT NOT NULL DEFAULT 1,
            talabalar_soni INT NOT NULL DEFAULT 25,
            kurator VARCHAR(80) NOT NULL
        )$end",
        "CREATE TABLE IF NOT EXISTS davomat (
            id $id,
            guruh_id INT NOT NULL,
            talaba_ism VARCHAR(80) NOT NULL,
            dushanba VARCHAR(2) NOT NULL DEFAULT '+',
            seshanba VARCHAR(2) NOT NULL DEFAULT '+',
            chorshanba VARCHAR(2) NOT NULL DEFAULT '+',
            payshanba VARCHAR(2) NOT NULL DEFAULT '+',
            juma VARCHAR(2) NOT NULL DEFAULT '+',
            izoh VARCHAR(200) DEFAULT '',
            FOREIGN KEY (guruh_id) REFERENCES guruhlar(id) ON DELETE CASCADE
        )$end",
        "CREATE TABLE IF NOT EXISTS arizalar (
            id $id,
            foydalanuvchi_id INT DEFAULT NULL,
            ism VARCHAR(80) NOT NULL,
            email VARCHAR(120) NOT NULL,
            guruh VARCHAR(20) NOT NULL,
            sana DATE NOT NULL,
            sabab VARCHAR(20) NOT NULL DEFAULT 'kasal',
            izoh TEXT,
            holat VARCHAR(20) NOT NULL DEFAULT 'kutilmoqda',
            yaratilgan DATETIME NOT NULL
        )$end",
        "CREATE TABLE IF NOT EXISTS xabarlar (
            id $id,
            ism VARCHAR(80) NOT NULL,
            email VARCHAR(120) NOT NULL,
            mavzu VARCHAR(100) NOT NULL,
            xabar TEXT NOT NULL,
            yaratilgan DATETIME NOT NULL
        )$end",
    ];
    foreach ($jadvallar as $sql) $pdo->exec($sql);
    if ((int)$pdo->query('SELECT COUNT(*) FROM foydalanuvchilar')->fetchColumn() > 0) return;

    $hozir = date('Y-m-d H:i:s');
    $u = $pdo->prepare('INSERT INTO foydalanuvchilar (ism, email, guruh, parol_hash, rol, yaratilgan) VALUES (?,?,?,?,?,?)');
    $u->execute(['Turobov Ibrohim', 'ibrohimturobov2005@gmail.com', 'Dekanat', password_hash('Admin123', PASSWORD_DEFAULT), 'admin', $hozir]);
    $u->execute(['Aliyev Anvar', 'talaba@samdu.uz', 'DI-101', password_hash('Talaba123', PASSWORD_DEFAULT), 'student', $hozir]);

    $g = $pdo->prepare('INSERT INTO guruhlar (nomi, yonalish, kurs, talabalar_soni, kurator) VALUES (?,?,?,?,?)');
    $guruhlar = [
        ['DI-101', 'Dasturiy injiniring', 1, 25, 'dots. A. Karimov'],
        ['DI-102', 'Dasturiy injiniring', 1, 27, 'o\'qit. N. Xolmatova'],
        ['SI-101', "Sun'iy intellekt", 1, 24, 'dots. B. Rahimov'],
        ['SI-102', "Sun'iy intellekt", 1, 26, 'o\'qit. D. Toshmatov'],
        ['RT-201', 'Raqamli texnologiyalar', 2, 23, 'dots. S. Qodirov'],
        ['KI-201', 'Kompyuter injiniringi', 2, 28, 'o\'qit. M. Usmonova'],
    ];
    foreach ($guruhlar as $r) $g->execute($r);

    $d = $pdo->prepare('INSERT INTO davomat (guruh_id, talaba_ism, dushanba, seshanba, chorshanba, payshanba, juma, izoh) VALUES (?,?,?,?,?,?,?,?)');
    $davomat = [
        [1, 'Aliyev Anvar', '+', '+', '-', '+', '+', 'Chorshanba kechikdi'],
        [1, 'Karimova Dilnoza', '+', '+', '+', '+', '+', 'Faol talaba'],
        [1, 'Rustamov Jasur', '-', '+', '+', '-', '+', 'Ogohlantirish berildi'],
        [1, 'Saidova Malika', '+', '+', '+', '+', '-', ''],
        [1, 'Turobov Ibrohim', '+', '+', '+', '+', '+', 'Guruh sardori'],
        [2, 'Nazarov Bekzod', '+', '-', '+', '+', '+', ''],
        [2, 'Olimova Sevara', '+', '+', '+', '+', '+', ''],
        [2, 'Xasanov Sardor', '+', '+', 's', '+', '+', 'Tibbiy ma\'lumotnoma'],
        [3, 'Qosimov Sherzod', '+', '+', '+', '-', '+', ''],
        [3, 'Yuldasheva Madina', '+', '+', '+', '+', '+', ''],
        [4, 'Ergashev Doston', '-', '-', '+', '+', '+', 'Dekanat nazoratida'],
        [4, 'Mirzayeva Mohira', '+', '+', '+', '+', '+', ''],
    ];
    foreach ($davomat as $r) $d->execute($r);

    $a = $pdo->prepare('INSERT INTO arizalar (foydalanuvchi_id, ism, email, guruh, sana, sabab, izoh, holat, yaratilgan) VALUES (?,?,?,?,?,?,?,?,?)');
    $a->execute([2, 'Aliyev Anvar', 'talaba@samdu.uz', 'DI-101', date('Y-m-d', strtotime('-2 day')), 'kasal', 'Poliklinikadan tibbiy ma\'lumotnoma mavjud.', 'tasdiqlangan', $hozir]);
    $a->execute([null, 'Rustamov Jasur', 'jasur@samdu.uz', 'DI-101', date('Y-m-d', strtotime('-1 day')), 'oila', 'Oilaviy sababga ko\'ra qatnasha olmadim.', 'kutilmoqda', $hozir]);
    $a->execute([null, 'Ergashev Doston', 'doston@samdu.uz', 'SI-102', date('Y-m-d'), 'boshqa', 'Olimpiada tayyorgarlik mashg\'uloti.', 'kutilmoqda', $hozir]);

    $pdo->prepare('INSERT INTO xabarlar (ism, email, mavzu, xabar, yaratilgan) VALUES (?,?,?,?,?)')
        ->execute(['Karimova Dilnoza', 'dilnoza@samdu.uz', 'Dars jadvali', 'DI-101 guruhining juma kungi amaliyot xonasi o\'zgardimi?', $hozir]);
}
