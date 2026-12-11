<?php
$page = 'login'; $title = 'Log in'; require_once 'includes/functions.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
  $row = q('SELECT * FROM users WHERE username=?', [$u])->fetch();
  if ($row && password_verify($p, $row['password'])) {
    session_regenerate_id(true);
    $_SESSION = ['type' => 'staff', 'id' => $row['id'], 'name' => $row['name'], 'role' => $row['role'], 'manager' => !empty($row['is_manager'])];
    header('Location: staff.php'); exit;
  }
  $err = 'Wrong username or password. Please try again.';
}
require 'includes/header.php';
?>
<div class="wrap sec narrow">
  <h1>Welcome back</h1>
  <img class="pic" src="img/illustration.jpg" alt="A nurse talking with a patient" width="200" height="200">
  <p>Sign in to open the Staff Portal.</p>
  <div class="tabs who"><button type="button" class="on">I work here</button></div>
  <?php if ($err): ?><div class="toast err"><?= e($err) ?></div><?php endif ?>
  <form method="post" class="card">
    <label for="username">Username</label><input id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" required>
    <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required>
    <p><label><input type="checkbox" id="show" style="width:auto"> Show password</label></p>
    <button class="btn">Log in</button>
  </form>
  <p>Are you a patient? <a href="signup.php">Create an account or log in here</a>.</p>
</div>
<?php require 'includes/footer.php'; ?>
