<?php
require_once __DIR__ . '/includes/sorovlar.php';
$u = login_talab();
$sarlavha = 'Arizani tahrirlash';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$st = db()->prepare("SELECT * FROM arizalar WHERE id = ? AND (foydalanuvchi_id = ? OR email = ?) AND holat = 'kutilmoqda'");
$st->execute([$id, $u['id'], $u['email']]);
$f = $st->fetch();
if (!$f) {
    flash("Ariza topilmadi yoki uni tahrirlab bo'lmaydi.", 'xato');
    yonaltir('profil.php');
}
$guruhNomlari = array_column(guruhlar_ol(), 'nomi');
$xatolar = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_tekshir()) {
    $guruh = post('guruh');
    $sana  = post('sana');
    $sabab = post('sabab');
    $izoh  = mb_substr(post('izoh'), 0, 500);
    if (!in_array($guruh, $guruhNomlari, true)) $xatolar['guruh'] = 'Guruhni tanlang.';
    if ($m = v_sana($sana)) $xatolar['sana'] = $m;
    if (!isset(SABABLAR[$sabab])) $xatolar['sabab'] = 'Sababni tanlang.';
    if (mb_strlen($izoh) < 10) $xatolar['izoh'] = 'Izoh kamida 10 belgi bo\'lsin.';
    if (!$xatolar) {
        db()->prepare('UPDATE arizalar SET guruh=?, sana=?, sabab=?, izoh=? WHERE id=?')->execute([$guruh, $sana, $sabab, $izoh, $id]);
        flash("Ariza #$id yangilandi.", 'ok');
        yonaltir('profil.php');
    }
    $f = array_merge($f, compact('guruh', 'sana', 'sabab', 'izoh'));
}
require __DIR__ . '/includes/header.php';
?>
<h1>Ariza #<?= (int)$id ?> ni tahrirlash</h1>
<section>
  <form method="post" novalidate>
    <?= csrf_input() ?>
    <label for="guruh">Guruh</label>
    <select id="guruh" name="guruh"><?php foreach ($guruhNomlari as $gn): ?><option value="<?= e($gn) ?>"<?= $f['guruh'] === $gn ? ' selected' : '' ?>><?= e($gn) ?></option><?php endforeach; ?></select>
    <label for="sana">Qoldirilgan sana</label>
    <input type="date" id="sana" name="sana" value="<?= e($f['sana']) ?>"><?= xato($xatolar, 'sana') ?>
    <label>Sabab</label>
    <div class="radio-qator"><?php foreach (SABABLAR as $k => $nomi): ?><label class="inline-lbl"><input type="radio" name="sabab" value="<?= $k ?>"<?= $f['sabab'] === $k ? ' checked' : '' ?>> <?= e($nomi) ?></label><?php endforeach; ?></div>
    <label for="izoh">Izoh</label>
    <textarea id="izoh" name="izoh" rows="4" maxlength="500" data-hisoblagich="izohHisob"><?= e($f['izoh']) ?></textarea>
    <small class="hisoblagich" id="izohHisob">0 / 500</small><?= xato($xatolar, 'izoh') ?>
    <button type="submit">Saqlash</button>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
