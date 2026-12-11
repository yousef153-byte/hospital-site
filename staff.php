<?php
$page = 'staff'; $title = 'Staff Portal'; require_once 'includes/functions.php'; need('staff');
$role = $_SESSION['role'];
$manager = !empty($_SESSION['manager']);   // creates staff accounts and sees salaries
$full = $role !== 'nurse';                  // doctors and managers can change everything about patients
$label = $manager ? 'manager' . ($role === 'doctor' ? ' and doctor' : '') : $role;
$S = ['1' => ['Minor Surgery', 1500], '2' => ['Major Surgery', 4000], '3' => ['Emergency Surgery', 6500]];
function go($t, $m, $ok = 1) { header('Location: staff.php?t=' . $t . '&ok=' . $ok . '&m=' . urlencode($m)); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_ok()) go('patients', 'Your session expired. Please try again.', 0);
  $a = $_POST['a'] ?? ''; $pid = (int)($_POST['pid'] ?? 0); $amt = (float)($_POST['amount'] ?? 0);
  $p = $pid ? q('SELECT * FROM patients WHERE id=?', [$pid])->fetch() : null;
  if (in_array($a, ['fee', 'pay', 'room', 'discharge', 'surgery']) && !$p) go('patients', 'Patient not found.', 0);
  try {
    switch ($a) {
      case 'add_patient':
        $n = trim($_POST['name'] ?? ''); $u = $_POST['username'] ?? ''; $pw = $_POST['password'] ?? '';
        if (!$n || !ctype_alnum($u) || !ctype_alnum($pw)) go('patients', 'Name is required. Username and password: letters and digits only.', 0);
        q('INSERT INTO patients(name,history,doctor_id,fees,username,password) VALUES(?,?,?,?,?,?)',
          [$n, trim($_POST['history'] ?? ''), (int)$_POST['doctor_id'], CONSULT, $u, password_hash($pw, PASSWORD_DEFAULT)]);
        if (!empty($_POST['room'])) assign_room(db()->lastInsertId());
        go('patients', 'Patient added.');
      case 'fee':
        if ($amt <= 0) go('patients', 'Amount must be above zero.', 0);
        q('UPDATE patients SET fees=fees+? WHERE id=?', [$amt, $pid]); go('patients', 'Fee added.');
      case 'pay':
        if ($amt <= 0 || $amt > $p['fees']) go('patients', 'Payment must be above zero and not more than the balance.', 0);
        q('UPDATE patients SET fees=fees-? WHERE id=?', [$amt, $pid]); go('patients', 'Payment recorded.');
      case 'room':
        if ($p['room_id']) { release_room($pid); go('patients', 'Room released.'); }
        if (assign_room($pid)) go('patients', 'Room assigned.');
        go('patients', 'No free rooms available.', 0);
      case 'discharge':
        if (!$full) go('patients', 'Only doctors and the manager can discharge patients.', 0);
        release_room($pid); q('DELETE FROM patients WHERE id=?', [$pid]); go('patients', 'Patient discharged.');
      case 'surgery':
        $s = $S[$_POST['type'] ?? ''] ?? null;
        if (!$s) go('surgeries', 'Choose a surgery type.', 0);
        if (!assign_room($pid)) go('surgeries', 'Cannot reserve a surgery without a free room.', 0);
        $room = q('SELECT room_id FROM patients WHERE id=?', [$pid])->fetchColumn();
        q("UPDATE patients SET fees=fees+?, history=CONCAT(COALESCE(history,''),' | Scheduled: ',?) WHERE id=?", [$s[1], $s[0], $pid]);
        q('INSERT INTO surgeries(type,cost,patient_id,doctor_id,room_id) VALUES(?,?,?,?,?)', [$s[0], $s[1], $pid, $p['doctor_id'], $room]);
        go('surgeries', $s[0] . ' reserved.');
      case 'employee':
        if (!$manager) go('staff', 'Only the manager can create staff accounts.', 0);
        $r = $_POST['role'] === 'doctor' ? 'doctor' : 'nurse'; $n = trim($_POST['name'] ?? ''); $u = $_POST['username'] ?? ''; $pw = $_POST['password'] ?? '';
        if (!$n || !ctype_alnum($u) || !ctype_alnum($pw)) go('staff', 'Name is required. Username and password: letters and digits only.', 0);
        q('INSERT INTO users(name,role,speciality,salary,username,password) VALUES(?,?,?,?,?,?)',
          [$n, $r, $r === 'doctor' ? trim($_POST['speciality'] ?? '') : null, 5000, $u, password_hash($pw, PASSWORD_DEFAULT)]);
        go('staff', ucfirst($r) . ' account created.');
    }
  } catch (PDOException $x) { go('patients', 'Could not save. That username may already exist.', 0); }
}

$docs = q("SELECT id, name, speciality FROM users WHERE role='doctor' ORDER BY name")->fetchAll();
$pts = q('SELECT p.*, u.name dname FROM patients p LEFT JOIN users u ON u.id=p.doctor_id ORDER BY p.id')->fetchAll();
$sg = q('SELECT s.*, p.name pname, u.name dname FROM surgeries s JOIN patients p ON p.id=s.patient_id LEFT JOIN users u ON u.id=s.doctor_id ORDER BY s.id')->fetchAll();
$emp = q('SELECT * FROM users ORDER BY id')->fetchAll();
$rooms = q('SELECT * FROM rooms ORDER BY id')->fetchAll();
$msgs = q('SELECT * FROM messages ORDER BY id DESC')->fetchAll();
$occupied = array_filter($pts, fn($p) => $p['room_id']);
usort($occupied, fn($a, $b) => $a['room_id'] <=> $b['room_id']);
require 'includes/header.php';
?>
<div class="wrap sec">
  <div class="row"><div><h1>Staff Portal</h1><p>Signed in as <?= e($_SESSION['name']) ?> <small class="role"><?= e($label) ?></small></p></div><a class="btn alt sm" href="logout.php">Log out</a></div>
  <?php if (!empty($_GET['m'])): ?><div class="toast <?= empty($_GET['ok']) ? 'err' : '' ?>"><?= e($_GET['m']) ?></div><?php endif ?>
  <?php $free = count(array_filter($rooms, fn($r) => $r['is_free'])); ?>
  <div class="cards">
    <div class="card"><b><?= count($pts) ?></b>Patients</div>
    <div class="card"><b><?= $free ?></b>Free rooms (of <?= count($rooms) ?>)</div>
    <div class="card"><b>$<?= number_format(array_sum(array_column($pts, 'fees')), 2) ?></b>Total owed</div>
    <div class="card"><b><?= count($msgs) ?></b>Messages</div>
  </div>
  <?php if (!$full): ?><p class="note">Nurses can't discharge patients or create staff accounts.</p><?php elseif (!$manager): ?><p class="note">Only the manager can create staff accounts and see salaries.</p><?php endif ?>
  <div class="tabs">
    <button data-tab="patients">Patients</button><button data-tab="surgeries">Surgeries</button>
    <button data-tab="staff">Staff</button><button data-tab="rooms">Rooms</button><button data-tab="messages">Messages (<?= count($msgs) ?>)</button>
  </div>

  <div class="pane" id="patients">
    <div class="bar"><input id="q" type="search" placeholder="Search patients by name or ID"><span class="hint">Click a column title to sort.</span></div>
    <div class="scroll"><table id="pt"><thead><tr><th>ID</th><th>Name</th><th>Doctor</th><th>Room</th><th>Balance</th><th>Add fee / pay</th><th>Room action</th><?php if ($full): ?><th>Discharge</th><?php endif ?></tr></thead><tbody>
    <?php foreach ($pts as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= e($p['name']) ?></td>
        <td><?= $p['dname'] ? 'Dr. ' . e($p['dname']) : '-' ?></td>
        <td><?= $p['room_id'] ? '<span class="badge">Room #' . (int)$p['room_id'] . '</span>' : '<span class="badge grey">No room</span>' ?></td>
        <td><?= $p['fees'] > 0 ? '<span class="badge red">Owes $' . number_format($p['fees'], 2) . '</span>' : '<span class="badge">Paid</span>' ?></td>
        <td class="act"><form method="post" action="?t=patients"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="pid" value="<?= $p['id'] ?>">
          <input type="number" name="amount" step="0.01" min="0" placeholder="$" aria-label="Amount">
          <button name="a" value="fee" class="btn sm alt">Add fee</button><button name="a" value="pay" class="btn sm">Pay</button></form></td>
        <td class="act"><form method="post" action="?t=patients"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="pid" value="<?= $p['id'] ?>">
          <button name="a" value="room" class="btn sm alt"><?= $p['room_id'] ? 'Release room' : 'Assign room' ?></button></form></td>
        <?php if ($full): ?>
        <td class="act"><form method="post" action="?t=patients"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="pid" value="<?= $p['id'] ?>">
          <button name="a" value="discharge" class="btn sm red" data-confirm="Discharge <?= e($p['name']) ?>?">Discharge</button></form></td>
        <?php endif ?>
      </tr>
    <?php endforeach ?>
    <?php if (!$pts): ?><tr><td colspan="8">No patients yet. Add the first one with the button below.</td></tr><?php endif ?>
    </tbody></table></div>
    <details class="card"><summary>Add a new patient</summary>
      <form method="post" action="?t=patients"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="a" value="add_patient">
        <label>Name</label><input name="name" required>
        <label>Medical history</label><textarea name="history" rows="2"></textarea>
        <label>Doctor</label><select name="doctor_id"><?php foreach ($docs as $d): ?><option value="<?= $d['id'] ?>">Dr. <?= e($d['name']) ?> (<?= e($d['speciality']) ?>)</option><?php endforeach ?></select>
        <label>Portal username</label><input name="username" required pattern="[A-Za-z0-9]+">
        <label>Portal password</label><input name="password" type="password" required pattern="[A-Za-z0-9]+">
        <label><input type="checkbox" name="room" value="1" style="width:auto"> Reserve a room (+$<?= ROOM_FEE ?>)</label>
        <p><button class="btn">Add patient</button></p>
      </form></details>
  </div>


  <div class="pane" id="surgeries">
    <form method="post" action="?t=surgeries" class="card inline"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="a" value="surgery">
      <div><label>Patient</label><select name="pid"><?php foreach ($pts as $p): ?><option value="<?= $p['id'] ?>">#<?= $p['id'] ?> <?= e($p['name']) ?></option><?php endforeach ?></select></div>
      <div><label>Surgery</label><select name="type"><?php foreach ($S as $k => $s): ?><option value="<?= $k ?>"><?= $s[0] ?> ($<?= number_format($s[1]) ?>)</option><?php endforeach ?></select></div>
      <div><button class="btn">Reserve surgery</button></div>
    </form>
    <div class="scroll"><table><tr><th>ID</th><th>Type</th><th>Patient</th><th>Doctor</th><th>Room</th><th>Cost</th></tr>
    <?php foreach ($sg as $s): ?><tr><td><?= $s['id'] ?></td><td><?= e($s['type']) ?></td><td><?= e($s['pname']) ?></td><td><?= $s['dname'] ? 'Dr. ' . e($s['dname']) : '-' ?></td><td>#<?= (int)$s['room_id'] ?></td><td>$<?= number_format($s['cost'], 2) ?></td></tr><?php endforeach ?>
    </table></div>
  </div>

  <div class="pane" id="staff">
    <div class="scroll"><table><tr><th>ID</th><th>Name</th><th>Role</th><th>Speciality</th><?php if ($manager): ?><th>Salary</th><?php endif ?></tr>
    <?php foreach ($emp as $u): ?><tr><td><?= $u['id'] ?></td><td><?= e($u['name']) ?></td><td><?= e($u['role'] === 'admin' ? 'manager' : $u['role'] . ($u['is_manager'] ? ' and manager' : '')) ?></td><td><?= e($u['speciality'] ?? '-') ?></td><?php if ($manager): ?><td>$<?= number_format($u['salary']) ?></td><?php endif ?></tr><?php endforeach ?>
    </table></div>
    <?php if ($manager): ?>
    <details class="card"><summary>Create a doctor or nurse account</summary>
      <form method="post" action="?t=staff"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="a" value="employee">
        <label>Name</label><input name="name" required>
        <label>Role</label><select name="role"><option value="doctor">Doctor</option><option value="nurse">Nurse</option></select>
        <label>Speciality (doctors only)</label><input name="speciality">
        <label>Username</label><input name="username" required pattern="[A-Za-z0-9]+">
        <label>Password</label><input name="password" type="password" required pattern="[A-Za-z0-9]+">
        <p><button class="btn">Create account</button></p>
      </form></details>
    <?php endif ?>
  </div>

  <div class="pane" id="rooms">
    <p>Black rooms are free. Red rooms are occupied.</p>
    <div class="rooms"><?php foreach ($rooms as $r): ?><div class="room <?= $r['is_free'] ? 'free' : 'busy' ?>">#<?= $r['id'] ?></div><?php endforeach ?></div>
    <h2>Rooms in use</h2>
    <div class="scroll"><table><tr><th>Room</th><th>Patient</th><th>Doctor</th></tr>
    <?php foreach ($occupied as $p): ?><tr><td>#<?= (int)$p['room_id'] ?></td><td><?= e($p['name']) ?></td><td><?= $p['dname'] ? 'Dr. ' . e($p['dname']) : '-' ?></td></tr><?php endforeach ?>
    <?php if (!$occupied): ?><tr><td colspan="3">All rooms are free.</td></tr><?php endif ?>
    </table></div>
  </div>

  <div class="pane" id="messages">
    <?php if ($msgs): ?><div class="scroll"><table><tr><th>Date</th><th>From</th><th>Message</th></tr>
    <?php foreach ($msgs as $m): ?><tr><td><?= e(date('j M, H:i', strtotime($m['created']))) ?></td><td><?= e($m['name']) ?><br><small><?= e($m['email']) ?></small></td><td><?= nl2br(e($m['body'])) ?></td></tr><?php endforeach ?>
    </table></div><?php else: ?><p>No messages yet.</p><?php endif ?>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
