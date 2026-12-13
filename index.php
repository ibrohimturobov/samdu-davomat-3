<?php
require_once __DIR__ . '/includes/sorovlar.php';
$sahifa = 'index';
$sarlavha = 'Bosh sahifa';
$stat = umumiy_statistika();
$guruhStat = guruhlar_statistikasi();
require __DIR__ . '/includes/header.php';
?>
<div class="hero" style="background:linear-gradient(135deg,#0f2557,#1d3f8f)">
  <span class="belgi">2026-2027 o‘quv yili</span>
  <h1>Sun’iy intellekt va raqamli texnologiyalar fakulteti talabalari davomatini nazorat qilish tizimi</h1>
  <p>Sharof Rashidov nomidagi Samarqand davlat universiteti (1927-yilda tashkil etilgan) fakulteti guruhlari uchun yagona dinamik davomat tizimi.</p>
</div>

<!-- JS: statistika sanagich animatsiyasi -->
<div class="stat-grid">
  <div class="stat-box"><b class="sanagich" data-son="<?= $stat['guruhlar'] ?>">0</b><span>Akademik guruhlar</span></div>
  <div class="stat-box"><b class="sanagich" data-son="<?= $stat['talabalar'] ?>">0</b><span>Davomatdagi talabalar</span></div>
  <div class="stat-box"><b class="sanagich" data-son="<?= $stat['arizalar'] ?>">0</b><span>Yuborilgan arizalar</span></div>
  <div class="stat-box"><b class="sanagich" data-son="<?= $stat['xabarlar'] ?>">0</b><span>Dekanatga murojaatlar</span></div>
</div>

<section class="ikki">
  <div>
    <h2>Tizim nima qiladi</h2>
    <ul>
      <li>Guruhlar bo‘yicha davomatni jonli ko‘rsatadi va filtrlash imkonini beradi</li>
      <li>Dars qoldirish sabablarini elektron shaklda qabul qiladi va tasdiqlaydi</li>
      <li>Talabalar va dekanat (admin) uchun shaxsiy kabinet hamda hisobotlarni taqdim etadi</li>
    </ul>
    <h3>Davomatni belgilash tartibi</h3>
    <ol>
      <li>O‘qituvchi yoki dekanat tizimga avtorizatsiyadan o‘tadi</li>
      <li>Kerakli akademik guruhni tanlaydi</li>
      <li>Katakchani bosib kelgan (+), sababsiz (−) yoki sababli (S) holatini belgilaydi</li>
    </ol>
    <p><a class="tugma-link" href="davomat.php">Davomat jadvalini ochish →</a></p>
  </div>
  <div>
    <h2>Kampus xaritasi</h2>
    <p>Bino ustiga bosing:</p>
    <img class="rasm" src="images/campus.jpg" alt="Kampus xaritasi" usemap="#kampus">
    <map name="kampus">
      <area shape="rect" coords="40,60,280,180" href="fakultetlar.php" alt="Fakultetlar binosi">
      <area shape="rect" coords="320,60,560,180" href="davomat.php" alt="Davomat bo‘limi">
      <area shape="circle" coords="680,120,70" href="aloqa.php" alt="Qabulxona">
      <area shape="rect" coords="40,240,420,350" href="media.php" alt="Media markaz">
    </map>
  </div>
</section>

<section>
  <h2>Guruhlar kesimida haftalik davomat ko‘rsatkichi (GROUP BY)</h2>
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

<p id="qoida">Eslatma: sababsiz 3 martadan ko‘p dars qoldirgan talaba dekanatga chaqiriladi.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
