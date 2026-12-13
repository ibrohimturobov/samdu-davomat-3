<?php
require_once __DIR__ . '/includes/sorovlar.php';
$sahifa = 'davomat';
$sarlavha = 'Davomat jadvali';
$guruhlar = guruhlar_ol();
$guruhId = filter_input(INPUT_GET, 'guruh', FILTER_VALIDATE_INT) ?: 0;
$q = get('q');
$qaydlar = davomat_qidir($guruhId, $q);
require __DIR__ . '/includes/header.php';
?>
<h1>Talabalar haftalik davomati</h1>
<section>
  <!-- AJAX #1: Guruh va talaba ismi bo'yicha jonli filtrlash (api/davomat.php) -->
  <form class="filtr-qator" id="davomatFiltr" method="get" action="davomat.php">
    <select id="davomatGuruh" name="guruh">
      <option value="0">Barcha guruhlar</option>
      <?php foreach ($guruhlar as $g): ?>
        <option value="<?= (int)$g['id'] ?>"<?= $guruhId === (int)$g['id'] ? ' selected' : '' ?>><?= e($g['nomi']) ?> — <?= e($g['yonalish']) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="search" id="davomatQidiruv" name="q" value="<?= e($q) ?>" placeholder="🔍 Talaba F.I.Sh. bo'yicha qidiring...">
    <noscript><button type="submit">Ko'rish</button></noscript>
  </form>
  <p class="natija-soni" id="davomatSoni">Jami: <b><?= count($qaydlar) ?></b> nafar talaba</p>
  <div class="jadval-orash">
    <table>
      <thead>
        <tr><th>Guruh</th><th>Talaba</th><th>Dushanba</th><th>Seshanba</th><th>Chorshanba</th><th>Payshanba</th><th>Juma</th><th>Foiz</th><th>Izoh</th></tr>
      </thead>
      <tbody id="davomatTbody">
        <?php foreach ($qaydlar as $r): $foiz = davomat_foiz($r); ?>
          <tr>
            <td><b><?= e($r['guruh_nomi']) ?></b></td>
            <td><?= e($r['talaba_ism']) ?></td>
            <td><?= belgi_html($r['dushanba']) ?></td>
            <td><?= belgi_html($r['seshanba']) ?></td>
            <td><?= belgi_html($r['chorshanba']) ?></td>
            <td><?= belgi_html($r['payshanba']) ?></td>
            <td><?= belgi_html($r['juma']) ?></td>
            <td><span class="foiz <?= $foiz >= 80 ? 'yashil' : ($foiz >= 60 ? 'sariq' : 'qizil') ?>"><?= $foiz ?>%</span></td>
            <td><small><?= e($r['izoh']) ?></small></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p><span class="ha">+</span> darsda qatnashdi, <span class="yoq">−</span> sababsiz qatnashmadi, <span class="sababli">S</span> sababli (hujjat asosida).</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
