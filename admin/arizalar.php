<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: arizalar';
$adminSahifa = 'arizalar';
$holat = get('holat');
$sql = 'SELECT * FROM arizalar WHERE 1=1';
$p = [];
if (isset(ARIZA_HOLAT[$holat])) { $sql .= ' AND holat = ?'; $p[] = $holat; }
$st = db()->prepare($sql . ' ORDER BY id DESC');
$st->execute($p);
$arizalar = $st->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
<?php require __DIR__ . '/_menyu.php'; ?>
<h1>Dars qoldirish arizalarini boshqarish</h1>
<section>
  <form method="get" class="filtr-qator" style="margin-bottom:14px">
    <select name="holat" onchange="this.form.submit()">
      <option value="">Barcha holatlar</option>
      <?php foreach (ARIZA_HOLAT as $k => $n): ?><option value="<?= $k ?>"<?= $holat === $k ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?>
    </select>
  </form>
  <div class="jadval-orash">
    <table>
      <thead><tr><th>#</th><th>Talaba</th><th>Guruh</th><th>Sana</th><th>Sabab</th><th>Izoh</th><th>Holat (AJAX)</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($arizalar as $a): ?>
          <tr>
            <td><?= (int)$a['id'] ?></td>
            <td><?= e($a['ism']) ?><br><small><?= e($a['email']) ?></small></td>
            <td><b><?= e($a['guruh']) ?></b></td>
            <td><?= e($a['sana']) ?></td>
            <td><?= e(SABABLAR[$a['sabab']] ?? $a['sabab']) ?></td>
            <td><?= e($a['izoh']) ?></td>
            <td>
              <select class="ariza-holat" data-id="<?= (int)$a['id'] ?>">
                <?php foreach (ARIZA_HOLAT as $k => $n): ?><option value="<?= $k ?>"<?= $a['holat'] === $k ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?>
              </select>
            </td>
            <td><button type="button" class="k-btn qizil ochir-tugma" data-amal="ariza_ochir" data-id="<?= (int)$a['id'] ?>" data-nomi="ariza #<?= (int)$a['id'] ?>">🗑</button></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
