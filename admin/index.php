<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
$admin = admin_talab();
$root = '../';
$sarlavha = 'Dekanat: boshqaruv paneli';
$adminSahifa = 'index';
$stat = umumiy_statistika();
$guruhStat = guruhlar_statistikasi();
$oxirgi = db()->query('SELECT * FROM arizalar ORDER BY id DESC LIMIT 5')->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
<?php require __DIR__ . '/_menyu.php'; ?>
<h1>Dekanat boshqaruv paneli</h1>
<p>Salom, <b><?= e($admin['ism']) ?></b> (<?= e($admin['email']) ?>)! Statistika har 15 soniyada AJAX orqali yangilanadi <span class="jonli" id="statVaqt">● jonli</span></p>

<div class="stat-grid" id="statKartalar">
  <div class="stat-box"><b data-stat="guruhlar"><?= $stat['guruhlar'] ?></b><span>Guruhlar</span></div>
  <div class="stat-box"><b data-stat="talabalar"><?= $stat['talabalar'] ?></b><span>Davomatdagi talabalar</span></div>
  <div class="stat-box sariq"><b data-stat="kutilmoqda"><?= $stat['kutilmoqda'] ?></b><span>Kutilayotgan arizalar</span></div>
  <div class="stat-box"><b data-stat="arizalar"><?= $stat['arizalar'] ?></b><span>Jami arizalar</span></div>
  <div class="stat-box"><b data-stat="xabarlar"><?= $stat['xabarlar'] ?></b><span>Murojaatlar</span></div>
  <div class="stat-box"><b data-stat="foyd"><?= $stat['foyd'] ?></b><span>Foydalanuvchilar</span></div>
</div>

<section>
  <h2>Guruhlar bo'yicha haftalik davomat (GROUP BY)</h2>
  <div class="diagramma">
    <?php foreach ($guruhStat as $g):
      $jami = max(1, (int)$g['talaba_soni'] * 5);
      $foiz = (int)$g['talaba_soni'] > 0 ? (int)round((int)$g['kelgan_dars'] / $jami * 100) : 0;
    ?>
      <div class="diag-qator">
        <b><?= e($g['nomi']) ?></b>
        <span class="diag-chiziq"><i style="width:<?= $foiz ?>%"></i></span>
        <span><?= $foiz ?>% (<?= (int)$g['talaba_soni'] ?> talaba)</span>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section>
  <h2>Oxirgi dars qoldirish arizalari</h2>
  <table>
    <thead><tr><th>#</th><th>Talaba</th><th>Guruh</th><th>Sana</th><th>Sabab</th><th>Holat</th></tr></thead>
    <tbody>
      <?php foreach ($oxirgi as $a): ?>
        <tr>
          <td><?= (int)$a['id'] ?></td>
          <td><?= e($a['ism']) ?></td>
          <td><?= e($a['guruh']) ?></td>
          <td><?= e($a['sana']) ?></td>
          <td><?= e(SABABLAR[$a['sabab']] ?? $a['sabab']) ?></td>
          <td><span class="holat holat-<?= e($a['holat']) ?>"><?= e(ARIZA_HOLAT[$a['holat']] ?? $a['holat']) ?></span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
