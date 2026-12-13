<?php
$root     = $root ?? '';
$sahifa   = $sahifa ?? '';
$sarlavha = $sarlavha ?? 'Bosh sahifa';
$u        = joriy_foydalanuvchi();
$menyu = [
    'index'       => ['index.php', 'Bosh sahifa'],
    'fakultetlar' => ['fakultetlar.php', 'Fakultetlar'],
    'davomat'     => ['davomat.php', 'Davomat'],
    'qoldirilgan' => ['qoldirilgan.php', 'Qoldirilgan darslar'],
    'media'       => ['media.php', 'Media'],
    'aloqa'       => ['aloqa.php', 'Aloqa'],
];
?><!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<meta name="root" content="<?= e($root) ?>">
<title><?= e($sarlavha) ?> | <?= e(SAYT_NOMI) ?></title>
<link rel="stylesheet" href="<?= $root ?>css/style.css">
<link rel="stylesheet" href="<?= $root ?>css/dinamik.css">
<script>if(localStorage.getItem('samdu_mavzu')==='tungi')document.documentElement.classList.add('tungi');</script>
</head>
<body>
<header class="top">
  <img src="<?= $root ?>images/logo.png" alt="SamDU logotipi">
  <strong><a href="<?= $root ?>index.php" class="brand-link">SamDU SI va RT davomat</a></strong>
  <button type="button" class="burger" id="burger" aria-label="Menyu" aria-expanded="false">☰</button>
  <nav id="asosiyMenyu">
    <ul>
      <?php foreach ($menyu as $k => [$href, $nomi]): ?>
        <li><a href="<?= $root . $href ?>"<?= $sahifa === $k ? ' class="on"' : '' ?>><?= $nomi ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <div class="top-amallar">
    <button type="button" id="mavzuTugma" class="mavzu-btn" title="Tungi / kunduzgi rejim">🌙</button>
    <?php if ($u): ?>
      <?php if ($u['rol'] === 'admin'): ?><a class="auth-btn gold" href="<?= $root ?>admin/index.php">Admin</a><?php endif; ?>
      <a class="auth-btn" href="<?= $root ?>profil.php">👤 <?= e($u['ism']) ?></a>
      <a class="auth-btn" href="<?= $root ?>logout.php">Chiqish</a>
    <?php else: ?>
      <a class="auth-btn" href="<?= $root ?>login.php">Kirish</a>
      <a class="auth-btn gold" href="<?= $root ?>register.php">Ro'yxatdan o'tish</a>
    <?php endif; ?>
  </div>
</header>
<div id="toastlar" class="toastlar" aria-live="polite"></div>
<main>
<?php foreach (flash() as $f): ?>
  <div class="flash flash-<?= e($f['tur']) ?>"><?= e($f['xabar']) ?><button type="button" class="flash-yop">×</button></div>
<?php endforeach; ?>
