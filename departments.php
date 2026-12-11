<?php
$page = 'departments'; $title = 'Departments'; require 'includes/header.php';
$deps = [
  'cardiology'  => ['Cardiology', 'Cardiology', 'Heart check-ups, blood-pressure care and recovery plans that fit your daily life.'],
  'neurology'   => ['Neurology', 'Neurology', 'Help for migraines, dizziness, nerve pain and anything that affects the brain.'],
  'surgery'     => ['General Surgery', 'General Surgery', 'Planned and emergency operations, with a clear price list and a named surgeon.'],
  'orthopedics' => ['Orthopedics', 'Orthopedics', 'Bones, joints and muscles: from a sprained ankle to a knee replacement.'],
];
?>
<div class="wrap sec" id="top">
  <div class="intro"><div>
  <h1>Our departments</h1>
  <p>Jump straight to the one you need:</p>
  <div class="toc">
    <?php foreach ($deps as $k => $d): ?><a href="#<?= $k ?>"><?= $d[0] ?></a><?php endforeach ?>
    <a href="#where">Where to go</a><a href="#prices">Prices</a>
  </div>
  </div>
  <img class="banner" src="img/banners.jpg" alt="Illustration of a clinic, a ward, an operating room and a waiting area" width="584" height="612">
  </div>
  <?php foreach ($deps as $k => $d):
    $docs = q("SELECT name FROM users WHERE role='doctor' AND speciality=?", [$d[1]])->fetchAll(PDO::FETCH_COLUMN); ?>
    <section class="dep" id="<?= $k ?>">
      <img src="img/<?= $k ?>.png" alt="" width="80" height="80">
      <div>
        <h2><?= $d[0] ?></h2>
        <p><?= $d[2] ?></p>
        <p><b>Doctors:</b> <?= $docs ? e(implode(', ', array_map(fn($n) => 'Dr. ' . $n, $docs))) : 'to be announced' ?></p>
        <p><a href="doctors.php#doctor-table">See all doctors</a> &middot; <a href="contact.php">Book a visit</a> &middot; <a href="about.php#facilities">Our facilities</a></p>
        <a href="#top">Back to top</a>
      </div>
    </section>
  <?php endforeach ?>
  <section id="where">
    <h2>Where should I go?</h2>
    <div class="scroll"><table>
      <tr><th>If you have</th><th>Go to</th><th>More</th></tr>
      <tr><td>Chest pain, high blood pressure</td><td>Cardiology</td><td><a href="#cardiology">This page</a> &middot; <a href="doctors.php">Doctors</a></td></tr>
      <tr><td>Migraine, dizziness, nerve pain</td><td>Neurology</td><td><a href="#neurology">This page</a> &middot; <a href="doctors.php">Doctors</a></td></tr>
      <tr><td>Appendicitis or a planned operation</td><td>General Surgery</td><td><a href="#surgery">This page</a> &middot; <a href="doctors.php">Doctors</a></td></tr>
      <tr><td>A broken bone or joint pain</td><td>Orthopedics</td><td><a href="#orthopedics">This page</a> &middot; <a href="doctors.php">Doctors</a></td></tr>
      <tr><td>An emergency</td><td>Emergency entrance, open 24 hours</td><td><a href="index.php#hours">Opening hours</a> &middot; <a href="contact.php">Contact</a></td></tr>
    </table></div>
    <a href="#top">Back to top</a>
  </section>
  <section id="prices">
    <h2>Prices</h2>
    <div class="scroll"><table>
      <tr><th>Item</th><th>Price</th><th>More</th></tr>
      <tr><td>Consultation (added when you register)</td><td>$<?= CONSULT ?></td><td><a href="contact.php">Book a visit</a></td></tr>
      <tr><td>Room reservation</td><td>$<?= ROOM_FEE ?></td><td><a href="about.php#facilities">See our rooms</a></td></tr>
      <tr><td>Minor surgery</td><td>$1,500</td><td><a href="#surgery">General Surgery</a></td></tr>
      <tr><td>Major surgery</td><td>$4,000</td><td><a href="#surgery">General Surgery</a></td></tr>
      <tr><td>Emergency surgery</td><td>$6,500</td><td><a href="#surgery">General Surgery</a></td></tr>
    </table></div>
    <a href="#top">Back to top</a>
  </section>
</div>
<?php require 'includes/footer.php'; ?>
