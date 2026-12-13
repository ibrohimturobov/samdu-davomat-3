<?php
require_once __DIR__ . '/includes/sorovlar.php';
$sarlavha = "Ro'yxatdan o'tish";
if (joriy_foydalanuvchi()) yonaltir('profil.php');

$guruhNomlari = array_column(guruhlar_ol(), 'nomi');
$xatolar = [];
$f = ['ism' => '', 'email' => '', 'guruh' => $guruhNomlari[0] ?? 'DI-101'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = [
        'ism'   => post('ism'),
        'email' => mb_strtolower(post('email')),
        'guruh' => post('guruh'),
    ];
    $parol  = (string)($_POST['parol'] ?? '');
    $parol2 = (string)($_POST['parol2'] ?? '');

    if (!csrf_tekshir()) $xatolar['umumiy'] = "Xavfsizlik tokeni noto'g'ri.";
    if ($m = v_ism($f['ism'])) $xatolar['ism'] = $m;
    if ($m = v_email($f['email'])) $xatolar['email'] = $m;
    if (!in_array($f['guruh'], $guruhNomlari, true)) $xatolar['guruh'] = 'Guruhni tanlang.';
    if ($m = v_parol($parol)) $xatolar['parol'] = $m;
    if ($parol !== $parol2) $xatolar['parol2'] = 'Parollar mos kelmadi.';

    if (!isset($xatolar['email'])) {
        $st = db()->prepare('SELECT 1 FROM foydalanuvchilar WHERE email = ?');
        $st->execute([$f['email']]);
        if ($st->fetchColumn()) $xatolar['email'] = "Bu pochta allaqachon ro'yxatdan o'tgan.";
    }
    if (!$xatolar) {
        db()->prepare('INSERT INTO foydalanuvchilar (ism, email, guruh, parol_hash, rol, yaratilgan) VALUES (?,?,?,?,?,?)')
            ->execute([$f['ism'], $f['email'], $f['guruh'], password_hash($parol, PASSWORD_DEFAULT), 'student', date('Y-m-d H:i:s')]);
        kirish_qil(['id' => (int)db()->lastInsertId()]);
        flash("Xush kelibsiz, {$f['ism']}! Ro'yxatdan muvaffaqiyatli o'tdingiz.", 'ok');
        yonaltir('profil.php');
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="auth-quti">
  <h1>Talaba ro'yxatdan o'tishi</h1>
  <?php if (isset($xatolar['umumiy'])): ?><div class="flash flash-xato"><?= e($xatolar['umumiy']) ?></div><?php endif; ?>
  <section>
    <form method="post" novalidate>
      <?= csrf_input() ?>
      <label for="ism">F.I.Sh. *</label>
      <input type="text" id="ism" name="ism" value="<?= e($f['ism']) ?>" required data-qoida="ism">
      <?= xato($xatolar, 'ism') ?>
      <label for="email">Elektron pochta *</label>
      <!-- AJAX #3: Pochta bandligini tekshirish (api/email_tekshir.php) -->
      <input type="email" id="email" name="email" value="<?= e($f['email']) ?>" required data-qoida="email" data-band-tekshir="1">
      <small id="emailHolat" class="email-holat"></small>
      <?= xato($xatolar, 'email') ?>
      <label for="guruh">Guruh *</label>
      <select id="guruh" name="guruh">
        <?php foreach ($guruhNomlari as $gn): ?><option value="<?= e($gn) ?>"<?= $f['guruh'] === $gn ? ' selected' : '' ?>><?= e($gn) ?></option><?php endforeach; ?>
      </select>
      <label for="parol">Parol *</label>
      <div class="parol-quti">
        <input type="password" id="parol" name="parol" required data-qoida="parol">
        <button type="button" class="parol-korsat" data-maqsad="parol">👁</button>
      </div>
      <div class="kuch-chiziq"><span id="kuchChiziq"></span></div>
      <small id="kuchMatn" class="kuch-matn">Kamida 8 belgi, harf va raqam</small>
      <?= xato($xatolar, 'parol') ?>
      <label for="parol2">Parolni takrorlang *</label>
      <input type="password" id="parol2" name="parol2" required data-qoida="parol2">
      <?= xato($xatolar, 'parol2') ?>
      <button type="submit">Ro'yxatdan o'tish</button>
      <p>Akkauntingiz bormi? <a href="login.php">Tizimga kirish</a></p>
    </form>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
