<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: murojaatlar';
$adminSahifa = 'xabarlar';
$xabarlar = db()->query('SELECT * FROM xabarlar ORDER BY id DESC')->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
<?php require __DIR__ . '/_menyu.php'; ?>
<h1>Dekanatga kelgan murojaatlar</h1>
<section>
  <table>
    <thead><tr><th>#</th><th>Muallif</th><th>Mavzu</th><th>Xabar</th><th>Vaqt</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($xabarlar as $x): ?>
        <tr>
          <td><?= (int)$x['id'] ?></td>
          <td><?= e($x['ism']) ?><br><small><?= e($x['email']) ?></small></td>
          <td><b><?= e($x['mavzu']) ?></b></td>
          <td><?= e($x['xabar']) ?></td>
          <td><small><?= e(substr($x['yaratilgan'], 0, 16)) ?></small></td>
          <td><button type="button" class="k-btn qizil ochir-tugma" data-amal="xabar_ochir" data-id="<?= (int)$x['id'] ?>" data-nomi="xabar #<?= (int)$x['id'] ?>">🗑</button></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
