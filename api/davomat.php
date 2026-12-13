<?php
/** AJAX #1: Guruh va talaba ismi bo'yicha davomatni yuklash (GET) -> JSON */
require_once dirname(__DIR__) . '/includes/sorovlar.php';

$guruhId = filter_input(INPUT_GET, 'guruh', FILTER_VALIDATE_INT) ?: 0;
$q = mb_substr(get('q'), 0, 60);
$qaydlar = davomat_qidir($guruhId, $q);

$html = '';
foreach ($qaydlar as $r) {
    $foiz = davomat_foiz($r);
    $cls = $foiz >= 80 ? 'yashil' : ($foiz >= 60 ? 'sariq' : 'qizil');
    $html .= '<tr><td><b>' . e($r['guruh_nomi']) . '</b></td><td>' . e($r['talaba_ism']) . '</td>'
        . '<td>' . belgi_html($r['dushanba']) . '</td><td>' . belgi_html($r['seshanba']) . '</td>'
        . '<td>' . belgi_html($r['chorshanba']) . '</td><td>' . belgi_html($r['payshanba']) . '</td>'
        . '<td>' . belgi_html($r['juma']) . '</td>'
        . '<td><span class="foiz ' . $cls . '">' . $foiz . '%</span></td>'
        . '<td><small>' . e($r['izoh']) . '</small></td></tr>';
}
json_javob(['ok' => true, 'soni' => count($qaydlar), 'html' => $html]);
