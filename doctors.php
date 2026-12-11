<?php
$page = 'doctors'; $title = 'Doctors'; require 'includes/header.php';
$docs = q("SELECT name, speciality FROM users WHERE role='doctor' ORDER BY name")->fetchAll();
$nurses = q("SELECT name FROM users WHERE role='nurse' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
?>
<div class="wrap sec">
  <h1>Our doctors</h1>
  <label for="find">Search by name or speciality</label>
  <input id="find" type="search" placeholder="Try &ldquo;heart&rdquo; or &ldquo;Ahmed&rdquo;">
  <div class="grid" id="list">
    <?php foreach ($docs as $d): ?>
      <div class="card doc" data-s="<?= e(strtolower($d['name'] . ' ' . $d['speciality'])) ?>">
        <img src="img/doctor.svg" alt="" width="72" height="72">
        <h3>Dr. <?= e($d['name']) ?></h3><p><?= e($d['speciality']) ?></p>
        <a class="btn sm" href="contact.php">Book a visit</a>
      </div>
    <?php endforeach ?>
  </div>
  <p><a href="#doctor-table">Doctors table</a> &middot; <a href="#nurses">Nursing team</a> &middot; <a href="departments.php">Departments</a></p>
  <h2>Our team</h2>
  <div class="scroll"><table>
    <tr><th>Group</th><th>People</th><th>Go to</th></tr>
    <tr><td>Doctors</td><td><?= count($docs) ?></td><td><a href="#doctor-table">Doctors table</a> &middot; <a href="departments.php">Departments</a></td></tr>
    <tr><td>Nurses</td><td><?= count($nurses) ?></td><td><a href="#nurses">Nursing team</a> &middot; <a href="about.php#mission">Our Mission</a></td></tr>
    <tr><td>Need an appointment?</td><td>-</td><td><a href="contact.php">Contact us</a> &middot; <a href="departments.php#prices">Prices</a></td></tr>
  </table></div>
  <p id="none" hidden>No doctor matches your search.</p>
  <?php $key = ['Cardiology' => 'cardiology', 'Neurology' => 'neurology', 'General Surgery' => 'surgery', 'Orthopedics' => 'orthopedics']; ?>
  <h2 id="doctor-table">Doctors at a glance</h2>
  <div class="scroll"><table><tr><th>Doctor</th><th>Speciality</th><th>Department</th><th>Appointment</th></tr>
    <?php foreach ($docs as $d): ?>
      <tr class="docrow" data-s="<?= e(strtolower($d['name'] . ' ' . $d['speciality'])) ?>"><td>Dr. <?= e($d['name']) ?></td><td><?= e($d['speciality']) ?></td>
      <td><?= isset($key[$d['speciality']]) ? '<a href="departments.php#' . $key[$d['speciality']] . '">See department</a>' : '-' ?></td><td><a href="contact.php">Book a visit</a></td></tr>
    <?php endforeach ?>
  </table></div>
  <h2 id="nurses">Our nursing team</h2>
  <div class="scroll"><table><tr><th>Name</th><th>Role</th></tr>
    <?php foreach ($nurses as $n): ?><tr><td><?= e($n) ?></td><td>Nurse</td></tr><?php endforeach ?>
  </table></div>
</div>
<?php require 'includes/footer.php'; ?>
