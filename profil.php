<?php
require_once __DIR__ . '/includes/sorovlar.php';
$u = login_talab();
$sarlavha = 'Shaxsiy kabinet';
$st = db()->prepare('SELECT * FROM arizalar WHERE foydalanuvchi_id = ? OR email = ? ORDER BY id DESC');
$st->execute([$u['id'], $u['email']]);
$arizalar = $st->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<h1>Shaxsiy kabinet</h1>
<section class="profil-karta">
  <div class="avatar"><?= e(mb_strtoupper(mb_substr($u['ism'], 0, 1))) ?></div>
  <div>
    <h2 style="margin:0 0 6px"><?= e($u['ism']) ?></h2>
    <p style="margin:0 0 6px">📧 <?= e($u['email']) ?> · 🎓 Guruh: <b><?= e($u['guruh']) ?></b> · Rol: <b><?= e($u['rol']) ?></b></p>
    <p class="sessiya-info" style="margin:0">
      Sessiya ID: <code><?= e(substr(session_id(), 0, 10)) ?>…</code> ·
      Kirgan vaqt: <?= e($_SESSION['kirgan_vaqt'] ?? 'kuki orqali') ?> ·
      «Meni eslab qol» kukisi: <b><?= isset($_COOKIE['eslab']) ? 'faol' : "yo'q" ?></b>
    </p>
  </div>
</section>

<section>
  <h2>Mening dars qoldirish arizalarim</h2>
  <?php if ($arizalar): ?>
  <div class="jadval-orash">
    <table>
      <thead><tr><th>#</th><th>Guruh</th><th>Sana</th><th>Sabab</th><th>Izoh</th><th>Holat</th><th>Amal</th></tr></thead>
      <tbody>
        <?php foreach ($arizalar as $a): ?>
          <tr>
            <td><?= (int)$a['id'] ?></td>
            <td><?= e($a['guruh']) ?></td>
            <td><?= e($a['sana']) ?></td>
            <td><?= e(SABABLAR[$a['sabab']] ?? $a['sabab']) ?></td>
            <td><?= e($a['izoh']) ?></td>
            <td><span class="holat holat-<?= e($a['holat']) ?>"><?= e(ARIZA_HOLAT[$a['holat']] ?? $a['holat']) ?></span></td>
            <td>
              <?php if ($a['holat'] === 'kutilmoqda'): ?>
                <a class="k-btn" href="ariza_tahrir.php?id=<?= (int)$a['id'] ?>">✏ Tahrirlash</a>
              <?php else: ?>—<?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
    <p>Hali ariza yubormagansiz. <a href="qoldirilgan.php">Yangi ariza yuborish →</a></p>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
