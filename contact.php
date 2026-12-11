<?php
$page = 'contact'; $title = 'Contact'; require_once 'includes/functions.php';
$ok = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $n = trim($_POST['name'] ?? ''); $m = trim($_POST['email'] ?? ''); $t = trim($_POST['message'] ?? '');
  if ($n && filter_var($m, FILTER_VALIDATE_EMAIL) && strlen($t) >= 10) { q('INSERT INTO messages(name,email,body) VALUES(?,?,?)', [$n, $m, $t]); header('Location: contact.php?sent=1'); exit; }
  else $ok = false;
}
require 'includes/header.php';
?>
<div class="wrap sec">
  <h1>Talk to us</h1>
  <div class="cols">
    <form method="post" id="cf" novalidate>
      <?php if (isset($_GET['sent'])): ?><div class="toast">Thank you. We got your message and will reply soon.</div><?php endif ?>
      <?php if ($ok === false): ?><div class="toast err">Please fill in every field with a valid email.</div><?php endif ?>
      <label for="name">Your name</label><input id="name" name="name" value="<?= e($_POST['name'] ?? '') ?>" data-min="2"><small class="err" hidden>Please tell us your name.</small>
      <label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($_POST['email'] ?? '') ?>" data-min="5"><small class="err" hidden>That email does not look right.</small>
      <label for="message">How can we help?</label><textarea id="message" name="message" rows="5" data-min="10"><?= e($_POST['message'] ?? '') ?></textarea><small class="err" hidden>Write at least 10 characters.</small>
      <p><button class="btn">Send message</button></p>
    </form>
    <div class="card" id="info">
      <img src="img/corridor.jpg" alt="Hospital reception and corridor" width="612" height="306">
      <h3>Find us</h3>
      <p>Alexandria, Egypt<br>Reception: +20 3 000 0000<br>Emergency: 123</p>
      <h3>Opening hours</h3>
      <p>Clinics: Saturday to Thursday, 9 AM to 9 PM<br>Emergency: 24 hours</p>
      <h3>Quick links</h3>
      <div class="scroll"><table>
        <tr><th>For</th><th>Go to</th></tr>
        <tr><td>An appointment</td><td><a href="doctors.php">Choose a doctor</a></td></tr>
        <tr><td>Prices</td><td><a href="departments.php#prices">Price list</a></td></tr>
        <tr><td>Opening hours</td><td><a href="index.php#hours">Home page</a></td></tr>
        <tr><td>Who we are</td><td><a href="about.php">About us</a></td></tr>
      </table></div>
    </div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
