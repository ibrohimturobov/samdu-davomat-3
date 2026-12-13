<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: davomatni boshqarish';
$adminSahifa = 'davomat';
$guruhlar = guruhlar_ol();

// Yangi talaba qo'shish (INSERT)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_tekshir()) {
    $gid = filter_var($_POST['guruh_id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
    $ism = post('talaba_ism');
    $izoh = mb_substr(post('izoh'), 0, 200);
    if ($gid > 0 && !v_ism($ism)) {
        db()->prepare("INSERT INTO davomat (guruh_id, talaba_ism, dushanba, seshanba, chorshanba, payshanba, juma, izoh) VALUES (?,?,'+','+','+','+','+',?)")
            ->execute([$gid, $ism, $izoh]);
        flash("Talaba qo'shildi: $ism", 'ok');
    } else {
        flash("Guruh va talaba F.I.Sh. ni to'g'ri kiriting.", 'xato');
    }
    yonaltir('davomat.php');
}

$guruhId = filter_input(INPUT_GET, 'guruh', FILTER_VALIDATE_INT) ?: 0;
$qaydlar = davomat_qidir($guruhId, '');
require dirname(__DIR__) . '/includes/header.php';
?>
<?php require __DIR__ . '/_menyu.php'; ?>
<h1>Davomatni belgilash va boshqarish</h1>
<p>Istalgan kun katakchasini bosing — <b>+ → − → S</b> holati AJAX orqali darhol bazada yangilanadi!</p>

<section>
  <details>
    <summary style="cursor:pointer;font-weight:bold">➕ Davomat jadvaliga yangi talaba qo'shish</summary>
    <form method="post" style="margin-top:12px">
      <?= csrf_input() ?>
      <div class="filtr-qator">
        <select name="guruh_id" required>
          <?php foreach ($guruhlar as $g): ?><option value="<?= (int)$g['id'] ?>"><?= e($g['nomi']) ?></option><?php endforeach; ?>
        </select>
        <input type="text" name="talaba_ism" placeholder="Talaba F.I.Sh." required>
        <input type="text" name="izoh" placeholder="Izoh (ixtiyoriy)">
        <button type="submit" style="margin:0">Qo'shish</button>
      </div>
    </form>
  </details>
</section>

<section>
  <form method="get" class="filtr-qator" style="margin-bottom:14px">
    <select name="guruh" onchange="this.form.submit()">
      <option value="0">Barcha guruhlar</option>
      <?php foreach ($guruhlar as $g): ?><option value="<?= (int)$g['id'] ?>"<?= $guruhId === (int)$g['id'] ? ' selected' : '' ?>><?= e($g['nomi']) ?></option><?php endforeach; ?>
    </select>
  </form>
  <div class="jadval-orash">
    <table>
      <thead><tr><th>Guruh</th><th>Talaba</th><th>Du</th><th>Se</th><th>Ch</th><th>Pa</th><th>Ju</th><th>Foiz</th><th>O'chirish</th></tr></thead>
      <tbody>
        <?php foreach ($qaydlar as $r): $foiz = davomat_foiz($r); ?>
          <tr id="d-<?= (int)$r['id'] ?>">
            <td><b><?= e($r['guruh_nomi']) ?></b></td>
            <td><?= e($r['talaba_ism']) ?></td>
            <?php foreach (array_keys(KUNLAR) as $kun): $v = $r[$kun]; ?>
              <td><button type="button" class="katak-btn k-<?= $v === '+' ? 'ha' : ($v === 's' ? 's' : 'yoq') ?>" data-id="<?= (int)$r['id'] ?>" data-kun="<?= $kun ?>"><?= $v === '+' ? '+' : ($v === 's' ? 'S' : '−') ?></button></td>
            <?php endforeach; ?>
            <td class="foiz-katak"><span class="foiz <?= $foiz >= 80 ? 'yashil' : ($foiz >= 60 ? 'sariq' : 'qizil') ?>"><?= $foiz ?>%</span></td>
            <td><button type="button" class="k-btn qizil ochir-tugma" data-amal="davomat_ochir" data-id="<?= (int)$r['id'] ?>" data-nomi="<?= e($r['talaba_ism']) ?>">🗑</button></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
