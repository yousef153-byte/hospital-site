<?php
$page = 'patient'; $title = 'My account'; require_once 'includes/functions.php'; need('patient');
$id = $_SESSION['id']; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'review') {
  $st = (int)($_POST['stars'] ?? 0); $c = trim($_POST['comment'] ?? '');
  if (!csrf_ok()) $msg = 'Your session expired. Please try again.';
  elseif ($st < 1 || $st > 5 || strlen($c) < 5) $msg = 'Please choose 1 to 5 stars and write a few words.';
  else {
    q('INSERT INTO reviews(patient_id,name,stars,comment) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE stars=VALUES(stars), comment=VALUES(comment)',
      [$id, explode(' ', $_SESSION['name'])[0], $st, $c]);
    header('Location: patient.php?reviewed=1'); exit;
  }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {   // same rules as Patient.payFees()
  $amt = (float)($_POST['amount'] ?? 0);
  $owed = (float)q('SELECT fees FROM patients WHERE id=?', [$id])->fetchColumn();
  if (!csrf_ok()) $msg = 'Your session expired. Please try again.';
  elseif ($amt <= 0) $msg = 'Enter an amount above zero.';
  elseif ($amt > $owed) $msg = 'That is more than you owe ($' . number_format($owed, 2) . ').';
  else { q('UPDATE patients SET fees=fees-? WHERE id=?', [$amt, $id]); header('Location: patient.php?paid=1'); exit; }
}
$p = q('SELECT p.*, u.name dname, u.speciality FROM patients p LEFT JOIN users u ON u.id=p.doctor_id WHERE p.id=?', [$id])->fetch();
if (!$p) { session_destroy(); header('Location: login.php'); exit; }
$sx = q('SELECT * FROM surgeries WHERE patient_id=?', [$id])->fetchAll();
$rv = q('SELECT * FROM reviews WHERE patient_id=?', [$id])->fetch();
require 'includes/header.php';
?>
<div class="wrap sec">
  <div class="row"><h1>Hello, <?= e(explode(' ', $p['name'])[0]) ?></h1><a class="btn alt sm" href="logout.php">Log out</a></div>
  <?php if (isset($_GET['paid'])): ?><div class="toast">Payment received. Thank you!</div><?php endif ?>
  <?php if (isset($_GET['welcome'])): ?><div class="toast">Welcome! Your account is ready.</div><?php endif ?>
  <?php if (isset($_GET['reviewed'])): ?><div class="toast">Thank you for your review. It now shows on the About Us page.</div><?php endif ?>
  <?php if ($msg): ?><div class="toast err"><?= e($msg) ?></div><?php endif ?>
  <div class="grid">
    <div class="card"><small>Your doctor</small><h3><?= $p['dname'] ? 'Dr. ' . e($p['dname']) : 'Not assigned yet' ?></h3><p><?= e($p['speciality']) ?></p></div>
    <div class="card"><small>Your room</small><h3><?= $p['room_id'] ? 'Room #' . (int)$p['room_id'] : 'No room booked' ?></h3></div>
    <div class="card"><small>Balance to pay</small><h3 id="bal" data-v="<?= (float)$p['fees'] ?>">$<?= number_format($p['fees'], 2) ?></h3></div>
  </div>
  <h2>Pay your balance</h2>
  <form method="post" id="pay" class="paybox">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <label for="amount">Amount ($)</label>
    <input id="amount" name="amount" type="number" step="0.01" min="0.01" required>
    <p><button class="btn">Pay now</button> <button type="button" class="btn alt" id="all">Pay everything</button></p>
  </form>
  <h2>Your medical notes</h2>
  <ol class="notes"><?php foreach (explode(' | ', (string)$p['history']) as $n): ?><li><?= e($n) ?></li><?php endforeach ?></ol>
  <h2>Your surgeries</h2>
  <?php if ($sx): ?><div class="scroll"><table><tr><th>Type</th><th>Room</th><th>Cost</th></tr>
    <?php foreach ($sx as $s): ?><tr><td><?= e($s['type']) ?></td><td>#<?= (int)$s['room_id'] ?></td><td>$<?= number_format($s['cost'], 2) ?></td></tr><?php endforeach ?>
  </table></div><?php else: ?><p>No surgeries booked.</p><?php endif ?>
  <h2 id="review">Review your stay</h2>
  <form method="post" class="paybox">
    <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="do" value="review">
    <label for="stars">Your rating <span id="pre" class="stars"></span></label>
    <select id="stars" name="stars"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>" <?= ($rv['stars'] ?? 5) == $i ? 'selected' : '' ?>><?= $i ?> out of 5</option><?php endfor ?></select>
    <label for="comment">Tell us how it went</label>
    <textarea id="comment" name="comment" rows="3" required><?= e($rv['comment'] ?? '') ?></textarea>
    <p><button class="btn">Send review</button> <a href="about.php#reviews">See all reviews</a></p>
  </form>
  <p><button class="btn alt" id="print" type="button">Print summary</button></p>
</div>
<?php require 'includes/footer.php'; ?>
