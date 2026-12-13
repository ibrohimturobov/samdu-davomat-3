<?php
require_once __DIR__ . '/includes/sorovlar.php';
$sahifa = 'qoldirilgan';
$sarlavha = 'Qoldirilgan darslar';
$u = joriy_foydalanuvchi();
$guruhlar = guruhlar_ol();
$guruhNomlari = array_column($guruhlar, 'nomi');

$xatolar = [];
$f = [
    'ism'   => $u['ism'] ?? '',
    'email' => $u['email'] ?? '',
    'guruh' => ($u && in_array($u['guruh'], $guruhNomlari, true)) ? $u['guruh'] : ($guruhNomlari[0] ?? 'DI-101'),
    'sana'  => date('Y-m-d'),
    'sabab' => 'kasal',
    'izoh'  => '',
];

// 1-3, 6-talablar: Formadan ma'lumot qabul qilish, XSS/SQLi zararsizlantirish, validatsiya va INSERT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_tekshir()) {
        $xatolar['umumiy'] = "Xavfsizlik tokeni noto'g'ri.";
    } else {
        $f = [
            'ism'   => post('ism'),
            'email' => mb_strtolower(post('email')),
            'guruh' => post('guruh'),
            'sana'  => post('sana'),
            'sabab' => post('sabab'),
            'izoh'  => mb_substr(post('izoh'), 0, 500),
        ];
        if ($m = v_ism($f['ism'])) $xatolar['ism'] = $m;
        if ($m = v_email($f['email'])) $xatolar['email'] = $m;
        if (!in_array($f['guruh'], $guruhNomlari, true)) $xatolar['guruh'] = 'Guruhni ro\'yxatdan tanlang.';
        if ($m = v_sana($f['sana'])) $xatolar['sana'] = $m;
        if (!isset(SABABLAR[$f['sabab']])) $xatolar['sabab'] = 'Sababni tanlang.';
        if (mb_strlen($f['izoh']) < 10) $xatolar['izoh'] = "Izoh kamida 10 ta belgidan iborat bo'lishi kerak.";

        if (!$xatolar) {
            db()->prepare('INSERT INTO arizalar (foydalanuvchi_id, ism, email, guruh, sana, sabab, izoh, holat, yaratilgan) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$u['id'] ?? null, $f['ism'], $f['email'], $f['guruh'], $f['sana'], $f['sabab'], $f['izoh'], 'kutilmoqda', date('Y-m-d H:i:s')]);
            $id = db()->lastInsertId();
            flash("Arizangiz (#$id) muvaffaqiyatli qabul qilindi va dekanatga yuborildi!", 'ok');
            yonaltir($u ? 'profil.php' : 'qoldirilgan.php');
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<h1>Dars qoldirish sababi bo‘yicha elektron ariza</h1>
<?php if ($xatolar): ?>
  <div class="flash flash-xato">Formada xatoliklar bor:<ul><?php foreach ($xatolar as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<section class="ikki">
  <form method="post" id="arizaForma" novalidate>
    <?= csrf_input() ?>
    <label for="ism">F.I.Sh. *</label>
    <input type="text" id="ism" name="ism" value="<?= e($f['ism']) ?>" required data-qoida="ism">
    <?= xato($xatolar, 'ism') ?>
    <label for="email">Elektron pochta *</label>
    <input type="email" id="email" name="email" value="<?= e($f['email']) ?>" required data-qoida="email">
    <?= xato($xatolar, 'email') ?>
    <label for="guruh">Guruh *</label>
    <select id="guruh" name="guruh">
      <?php foreach ($guruhNomlari as $gn): ?>
        <option value="<?= e($gn) ?>"<?= $f['guruh'] === $gn ? ' selected' : '' ?>><?= e($gn) ?></option>
      <?php endforeach; ?>
    </select>
    <?= xato($xatolar, 'guruh') ?>
    <label for="sana">Qoldirilgan sana *</label>
    <input type="date" id="sana" name="sana" value="<?= e($f['sana']) ?>" required data-qoida="majburiy">
    <?= xato($xatolar, 'sana') ?>
    <label>Sabab *</label>
    <div class="radio-qator">
      <?php foreach (SABABLAR as $k => $nomi): ?>
        <label class="inline-lbl"><input type="radio" name="sabab" value="<?= $k ?>"<?= $f['sabab'] === $k ? ' checked' : '' ?>> <?= e($nomi) ?></label>
      <?php endforeach; ?>
    </div>
    <label for="izoh">Izoh (kamida 10 belgi) *</label>
    <textarea id="izoh" name="izoh" rows="4" maxlength="500" data-hisoblagich="izohHisob" required><?= e($f['izoh']) ?></textarea>
    <small class="hisoblagich" id="izohHisob">0 / 500</small>
    <?= xato($xatolar, 'izoh') ?>
    <button type="submit">Arizani yuborish</button>
  </form>
  <div>
    <h2>Ariza topshirish tartibi</h2>
    <ul>
      <li>Dars qoldirilganidan keyin 3 ish kuni ichida elektron ariza yuboring.</li>
      <li>Tizimga kirgan talabalar o'z arizalarini <a href="profil.php">Shaxsiy kabinet</a>da kuzatishi va tahrirlashi mumkin.</li>
      <li>Dekanat arizani ko'rib chiqib <b>Tasdiqlangan</b> yoki <b>Rad etilgan</b> holatiga o'tkazadi.</li>
    </ul>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
