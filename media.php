<?php
require_once __DIR__ . '/includes/functions.php';
$sahifa = 'media';
$sarlavha = 'Media markaz';
require __DIR__ . '/includes/header.php';
?>
<h1>Media markaz</h1>
<section>
  <h2>Fotogalereya</h2>
  <p>Rasmni bosing — kattalashtirilgan Lightbox oynasi ochiladi (← → bilan almashtirish, Esc bilan yopish).</p>
  <div class="ikki">
    <img class="rasm lightbox-rasm" src="images/rasm1.jpg" alt="Samarqand davlat universiteti binosi">
    <img class="rasm lightbox-rasm" src="images/rasm2.webp" alt="Zamonaviy o'quv auditoriyasi">
    <img class="rasm lightbox-rasm" src="images/campus.jpg" alt="SamDU kampus xaritasi">
  </div>
</section>
<section class="ikki">
  <div>
    <h2>Audio — Universitet madhiyasi</h2>
    <audio controls preload="none" src="audio/madhiya.mp3">Brauzer audio qo‘llamaydi.</audio>
  </div>
  <div>
    <h2>Video lavha</h2>
    <video controls muted preload="none" poster="images/rasm1.jpg" src="video/video.mp4">Brauzer video qo‘llamaydi.</video>
  </div>
</section>
<div class="lightbox" id="lightbox" hidden>
  <button type="button" class="lb-yop">×</button>
  <button type="button" class="lb-oldingi">‹</button>
  <figure><img id="lbRasm" src="" alt=""><figcaption id="lbIzoh"></figcaption></figure>
  <button type="button" class="lb-keyingi">›</button>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
