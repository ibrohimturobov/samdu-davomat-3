<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: guruhlar';
$adminSahifa = 'guruhlar';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_tekshir()) {
    if (post('amal') === 'ochir') {
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
        db()->prepare('DELETE FROM guruhlar WHERE id = ?')->execute([$id]);
        flash("Guruh #$id o'chirildi.", 'ok');
        yonaltir('guruhlar.php');
    }
    $nomi = strtoupper(post('nomi'));
    $yon  = post('yonalish');
    $kurs = filter_var($_POST['kurs'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
    $soni = filter_var($_POST['talabalar_soni'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 5, 'max_range' => 60]]);
    $kur  = post('kurator');
    if (mb_strlen($nomi) >= 3 && mb_strlen($yon) >= 3 && $kurs && $soni && mb_strlen($kur) >= 3) {
        try {
            db()->prepare('INSERT INTO guruhlar (nomi, yonalish, kurs, talabalar_soni, kurator) VALUES (?,?,?,?,?)')
                ->execute([$nomi, $yon, $kurs, $soni, $kur]);
            flash("Yangi guruh qo'shildi: $nomi", 'ok');
        } catch (PDOException $e) {
            flash('Bu nomdagi guruh allaqachon mavjud.', 'xato');
        }
    } else {
        flash("Barcha maydonlarni to'g'ri to'ldiring.", 'xato');
    }
    yonaltir('guruhlar.php');
}

$guruhlar = guruhlar_ol();
require dirname(__DIR__) . '/includes/header.php';
?>
<?php require __DIR__ . '/_menyu.php'; ?>
<h1>Akademik guruhlarni boshqarish</h1>
<section>
  <details>
    <summary style="cursor:pointer;font-weight:bold">➕ Yangi guruh qo'shish</summary>
    <form method="post" style="margin-top:12px">
      <?= csrf_input() ?>
      <div class="filtr-qator">
        <input type="text" name="nomi" placeholder="Masalan: DI-201" required>
        <input type="text" name="yonalish" placeholder="Yo'nalish nomi" required>
        <input type="number" name="kurs" min="1" max="4" value="1" required style="max-width:90px">
        <input type="number" name="talabalar_soni" min="5" max="60" value="25" required style="max-width:100px">
        <input type="text" name="kurator" placeholder="Kurator F.I.Sh." required>
        <button type="submit" style="margin:0">Qo'shish</button>
      </div>
    </form>
  </details>
</section>
<section>
  <table>
    <thead><tr><th>#</th><th>Guruh</th><th>Yo'nalish</th><th>Kurs</th><th>Talabalar</th><th>Kurator</th><th>Amallar</th></tr></thead>
    <tbody>
      <?php foreach ($guruhlar as $g): ?>
        <tr>
          <td><?= (int)$g['id'] ?></td>
          <td><b><?= e($g['nomi']) ?></b></td>
          <td><?= e($g['yonalish']) ?></td>
          <td><?= (int)$g['kurs'] ?>-kurs</td>
          <td><?= (int)$g['talabalar_soni'] ?></td>
          <td><?= e($g['kurator']) ?></td>
          <td class="amallar">
            <a class="k-btn" href="guruh_tahrir.php?id=<?= (int)$g['id'] ?>">✏ Tahrirlash</a>
            <form method="post" style="display:inline" data-tasdiq="«<?= e($g['nomi']) ?>» guruhini o'chirmoqchimisiz?">
              <?= csrf_input() ?><input type="hidden" name="amal" value="ochir"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
              <button type="submit" class="k-btn qizil">🗑 O'chirish</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
