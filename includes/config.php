<?php
/**
 * SamDU SI va RT fakulteti davomat tizimi — sozlamalar.
 * Lokal rejimda SQLite bilan ishlaydi; MySQL uchun config.local.php qo'shish mumkin.
 */
if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

defined('DB_DRIVER')   || define('DB_DRIVER', 'sqlite');
defined('DB_HOST')     || define('DB_HOST', 'localhost');
defined('DB_NAME')     || define('DB_NAME', 'samdu_davomat');
defined('DB_USER')     || define('DB_USER', 'root');
defined('DB_PASS')     || define('DB_PASS', '');
defined('SQLITE_PATH') || define('SQLITE_PATH', dirname(__DIR__) . '/data/davomat.sqlite');

define('SAYT_NOMI', 'SamDU SI va RT davomat');
define('ESLAB_KUN', 30);

date_default_timezone_set('Asia/Tashkent');
