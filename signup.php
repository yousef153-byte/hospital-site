<?php
$page = 'signup'; $title = 'Create account'; require_once 'includes/functions.php';
$err = ''; $mode = 'signup';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $mode = ($_POST['do'] ?? '') === 'login' ? 'login' : 'signup';
  $u = trim($_POST['username'] ?? ''); $pw = $_POST['password'] ?? '';
  if (!csrf_ok()) $err = 'Your session expired. Please try again.';
  elseif ($mode === 'login') {                      // a patient coming back
    $row = q('SELECT * FROM patients WHERE username=?', [$u])->fetch();
    if ($row && password_verify($pw, $row['password'])) {
      session_regenerate_id(true);
      $_SESSION = ['type' => 'patient', 'id' => $row['id'], 'name' => $row['name'], 'role' => 'patient', 'manager' => false];
      header('Location: patient.php'); exit;
    }
    $err = 'Wrong username or password. Please try again.';
  } else {                                          // a new patient
    $name = trim($_POST['name'] ?? '');
    if (strlen($name) < 2) $err = 'Please write your full name.';
    elseif (!preg_match('/^[A-Za-z0-9]{3,20}$/', $u)) $err = 'Username: 3 to 20 letters or digits, no spaces.';
    elseif (!preg_match('/^[A-Za-z0-9]{4,}$/', $pw)) $err = 'Password: at least 4 letters or digits, no spaces.';
    elseif ($pw !== ($_POST['confirm'] ?? '')) $err = 'The two passwords do not match.';
    elseif (q('SELECT 1 FROM patients WHERE username=? UNION SELECT 1 FROM users WHERE username=?', [$u, $u])->fetch()) $err = 'That username is taken. Please choose another one.';
    else {
      q('INSERT INTO patients(name,history,fees,username,password) VALUES(?,?,?,?,?)', [$name, 'Account created online', 0, $u, password_hash($pw, PASSWORD_DEFAULT)]);
      $id = db()->lastInsertId();
      session_regenerate_id(true);
      $_SESSION = ['type' => 'patient', 'id' => $id, 'name' => $name, 'role' => 'patient', 'manager' => false];
      header('Location: patient.php?welcome=1'); exit;
    }
  }
}
require 'includes/header.php';
?>
<div class="wrap sec narrow" data-start="<?= $mode ?>">
  <h1>Patient accounts</h1>
  <p>Create an account to see your doctor, room and bills, pay online and review your stay. Staff accounts are made by the manager, not here.</p>
  <?php if ($err): ?><div class="toast err"><?= e($err) ?></div><?php endif ?>
  <div class="tabs who"><button type="button" data-mode="signup">Create account</button><button type="button" data-mode="login">I already have one</button></div>

  <form method="post" class="card" id="signup"<?= $mode === 'signup' ? '' : ' hidden' ?>>
    <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="do" value="signup">
    <label for="s-name">Full name</label><input id="s-name" name="name" value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name" required>
    <label for="s-user">Username</label><input id="s-user" name="username" value="<?= $mode === 'signup' ? e($_POST['username'] ?? '') : '' ?>" autocomplete="username" pattern="[A-Za-z0-9]{3,20}" required>
    <small>3 to 20 letters or digits, no spaces.</small>
    <label for="s-pass">Password</label><input id="s-pass" name="password" type="password" autocomplete="new-password" pattern="[A-Za-z0-9]{4,}" required>
    <small>At least 4 letters or digits.</small>
    <label for="s-confirm">Confirm password</label><input id="s-confirm" name="confirm" type="password" autocomplete="new-password" required>
    <p class="hint" id="hint"></p>
    <button class="btn">Create account</button>
  </form>

  <form method="post" class="card" id="login"<?= $mode === 'login' ? '' : ' hidden' ?>>
    <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="do" value="login">
    <label for="l-user">Username</label><input id="l-user" name="username" value="<?= $mode === 'login' ? e($_POST['username'] ?? '') : '' ?>" autocomplete="username" required>
    <label for="l-pass">Password</label><input id="l-pass" name="password" type="password" autocomplete="current-password" required>
    <p><button class="btn">Log in</button></p>
  </form>
  <p>Do you work here? <a href="login.php">Staff login</a> &middot; <a href="index.php">Back to the home page</a></p>
</div>
<?php require 'includes/footer.php'; ?>
