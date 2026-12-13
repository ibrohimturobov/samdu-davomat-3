<?php
/** AJAX #5: Fakultet guruhlarini kurs va qidiruv bo'yicha filtrlash (GET) -> JSON */
require_once dirname(__DIR__) . '/includes/sorovlar.php';

$q = mb_substr(get('q'), 0, 60);
$kurs = get('kurs');
$guruhlar = guruhlar_ol($q, $kurs);

$html = '';
foreach ($guruhlar as $g) {
    $html .= '<tr><td><b>' . e($g['nomi']) . '</b></td><td>' . e($g['yonalish']) . '</td>'
        . '<td data-qiymat="' . (int)$g['kurs'] . '">' . (int)$g['kurs'] . '-kurs</td>'
        . '<td data-qiymat="' . (int)$g['talabalar_soni'] . '">' . (int)$g['talabalar_soni'] . '</td>'
        . '<td>' . e($g['kurator']) . '</td>'
        . '<td><a href="davomat.php?guruh=' . (int)$g['id'] . '">Ko‘rish →</a></td></tr>';
}
json_javob(['ok' => true, 'soni' => count($guruhlar), 'html' => $html]);
