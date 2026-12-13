<?php
$m = [
    'index'    => ['index.php', '📊 Boshqaruv paneli'],
    'davomat'  => ['davomat.php', '📋 Davomat (AJAX)'],
    'arizalar' => ['arizalar.php', '📝 Arizalar'],
    'guruhlar' => ['guruhlar.php', '🎓 Guruhlar'],
    'xabarlar' => ['xabarlar.php', '✉ Murojaatlar'],
];
?>
<div class="admin-menyu">
  <span class="admin-belgi">DEKANAT / ADMIN</span>
  <?php foreach ($m as $k => [$href, $nomi]): ?>
    <a href="<?= $href ?>"<?= ($adminSahifa ?? '') === $k ? ' class="faol"' : '' ?>><?= $nomi ?></a>
  <?php endforeach; ?>
  <a href="../logout.php" class="chiqish">Chiqish</a>
</div>
