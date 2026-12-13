<?php
require_once __DIR__ . '/includes/functions.php';
$sahifa = 'aloqa';
$sarlavha = 'Aloqa';
$u = joriy_foydalanuvchi();
require __DIR__ . '/includes/header.php';
?>
<h1>Dekanat bilan bog‘lanish</h1>
<section class="ikki">
  <div>
    <h2>Manzil va aloqa</h2>
    <ul>
      <li>Samarqand shahri, Universitet xiyoboni, 15 (140104)</li>
      <li>Telefon: +998 66 239-17-00</li>
      <li>Rasmiy sayt: samdu.uz</li>
      <li>Pochta: ibrohimturobov2005@gmail.com</li>
    </ul>
    <p><a href="index.php">← Kampus xaritasiga qaytish</a></p>
  </div>
  <!-- AJAX #4: Dekanatga xabar yuborish (api/aloqa.php) -->
  <form id="aloqaForma" action="api/aloqa.php" method="post" novalidate>
    <?= csrf_input() ?>
    <label for="a1">Ismingiz *</label>
    <input type="text" id="a1" name="ism" value="<?= e($u['ism'] ?? '') ?>" required data-qoida="ism">
    <label for="a2">Elektron pochta *</label>
    <input type="email" id="a2" name="email" value="<?= e($u['email'] ?? '') ?>" required data-qoida="email">
    <label for="a3">Mavzu *</label>
    <input type="text" id="a3" name="mavzu" placeholder="Masalan: Davomat bo'yicha savol" required data-qoida="majburiy">
    <label for="a4">Xabar *</label>
    <textarea id="a4" name="xabar" rows="4" maxlength="500" data-hisoblagich="aloqaHisob" required></textarea>
    <small class="hisoblagich" id="aloqaHisob">0 / 500</small>
    <button type="submit">Xabarni yuborish (AJAX)</button>
    <p id="aloqaNatija" class="natija-xabar"></p>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
