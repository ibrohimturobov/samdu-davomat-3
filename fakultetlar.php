<?php
require_once __DIR__ . '/includes/sorovlar.php';
$sahifa = 'fakultetlar';
$sarlavha = 'Fakultetlar';
$q = get('q');
$kurs = get('kurs');
$guruhlar = guruhlar_ol($q, $kurs);
require __DIR__ . '/includes/header.php';
?>
<h1>SamDU fakultetlari va akademik guruhlar</h1>
<section>
  <h2>Universitet fakultet va institutlari</h2>
  <ul>
    <li>Filologiya fakulteti</li>
    <li>Tarix fakulteti</li>
    <li>Matematika fakulteti</li>
    <li>Fizika fakulteti</li>
    <li>Agrobiotexnologiyalar va oziq-ovqat xavfsizligi instituti</li>
    <li>Biokimyo instituti</li>
    <li><strong>Sun’iy intellekt va raqamli texnologiyalar fakulteti</strong></li>
  </ul>
</section>
<section>
  <h2>Sun’iy intellekt va raqamli texnologiyalar fakulteti guruhlari</h2>
  <!-- AJAX #5 (api/guruhlar.php) + JS jadval ustunlarini saralash -->
  <div class="filtr-qator">
    <input type="search" id="guruhQidiruv" value="<?= e($q) ?>" placeholder="🔍 Guruh, yo'nalish yoki kurator bo'yicha qidiring...">
    <select id="guruhKurs">
      <option value="">Barcha kurslar</option>
      <option value="1"<?= $kurs === '1' ? ' selected' : '' ?>>1-kurs</option>
      <option value="2"<?= $kurs === '2' ? ' selected' : '' ?>>2-kurs</option>
    </select>
    <span class="hint">Ustun nomini bosib saralang ⇅</span>
  </div>
  <p class="natija-soni" id="guruhSoni">Topildi: <b><?= count($guruhlar) ?></b> ta guruh</p>
  <table id="guruhJadval" class="saralanadigan">
    <thead>
      <tr><th data-tur="matn">Guruh</th><th data-tur="matn">Yo‘nalish</th><th data-tur="son">Kurs</th><th data-tur="son">Talabalar</th><th data-tur="matn">Kurator</th><th>Davomat</th></tr>
    </thead>
    <tbody id="guruhTbody">
      <?php foreach ($guruhlar as $g): ?>
        <tr>
          <td><b><?= e($g['nomi']) ?></b></td>
          <td><?= e($g['yonalish']) ?></td>
          <td data-qiymat="<?= (int)$g['kurs'] ?>"><?= (int)$g['kurs'] ?>-kurs</td>
          <td data-qiymat="<?= (int)$g['talabalar_soni'] ?>"><?= (int)$g['talabalar_soni'] ?></td>
          <td><?= e($g['kurator']) ?></td>
          <td><a href="davomat.php?guruh=<?= (int)$g['id'] ?>">Ko‘rish →</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
