<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: guruhni tahrirlash';
$adminSahifa = 'guruhlar';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$st = db()->prepare('SELECT * FROM guruhlar WHERE id = ?');
$st->execute([$id]);
$g = $st->fetch();
if (!$g) { flash('Guruh topilmadi.', 'xato'); yonaltir('guruhlar.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_tekshir()) {
    $nomi = strtoupper(post('nomi'));
    $yon  = post('yonalish');
    $kurs = filter_var($_POST['kurs'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
    $soni = filter_var($_POST['talabalar_soni'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 5, 'max_range' => 60]]);
    $kur  = post('kurator');
    if (mb_strlen($nomi) >= 3 && mb_strlen($yon) >= 3 && $kurs && $soni && mb_strlen($kur) >= 3) {
        db()->prepare('UPDATE guruhlar SET nomi=?, yonalish=?, kurs=?, talabalar_soni=?, kurator=? WHERE id=?')
            ->execute([$nomi, $yon, $kurs, $soni, $kur, $id]);
        flash("Guruh yangilandi: $nomi", 'ok');
        yonaltir('guruhlar.php');
    }
    flash("Maydonlarni to'g'ri kiriting.", 'xato');
}
require dirname(__DIR__) . '/includes/header.php';
?>
<?php require __DIR__ . '/_menyu.php'; ?>
<h1>«<?= e($g['nomi']) ?>» guruhini tahrirlash (UPDATE)</h1>
<section>
  <form method="post">
    <?= csrf_input() ?>
    <label for="nomi">Guruh nomi</label><input type="text" id="nomi" name="nomi" value="<?= e($g['nomi']) ?>" required>
    <label for="yonalish">Yo'nalish</label><input type="text" id="yonalish" name="yonalish" value="<?= e($g['yonalish']) ?>" required>
    <label for="kurs">Kurs</label><input type="number" id="kurs" name="kurs" min="1" max="4" value="<?= (int)$g['kurs'] ?>" required>
    <label for="soni">Talabalar soni</label><input type="number" id="soni" name="talabalar_soni" min="5" max="60" value="<?= (int)$g['talabalar_soni'] ?>" required>
    <label for="kurator">Kurator</label><input type="text" id="kurator" name="kurator" value="<?= e($g['kurator']) ?>" required>
    <button type="submit">O'zgarishlarni saqlash</button>
  </form>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
