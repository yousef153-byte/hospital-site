<?php
$page = 'index'; $title = 'Home'; require 'includes/header.php';
$n = [
  'Doctors' => q("SELECT COUNT(*) FROM users WHERE role='doctor'")->fetchColumn(),
  'Patients in our care' => q('SELECT COUNT(*) FROM patients')->fetchColumn(),
  'Free rooms right now' => q('SELECT COUNT(*) FROM rooms WHERE is_free=1')->fetchColumn(),
];
$deps = [
  'cardiology'  => ['Cardiology', 'Heart check-ups and blood pressure'],
  'neurology'   => ['Neurology', 'Migraines, dizziness and nerve pain'],
  'surgery'     => ['General Surgery', 'Planned and emergency operations'],
  'orthopedics' => ['Orthopedics', 'Bones, joints and muscles'],
];
$news = q('SELECT * FROM news ORDER BY id DESC LIMIT 3')->fetchAll();
?>
<section class="hero"><div class="wrap hero-in">
  <div>
    <h1>Care that feels like home.</h1>
    <p>Doctors who listen, nurses who check in, and a team that explains every step. Book a visit or find your doctor in a minute.</p>
    <a class="btn" href="contact.php">Book a visit</a><a class="btn alt" href="doctors.php">Meet our doctors</a>
  </div>
  <img src="img/nurse.jpg" alt="A nurse smiling at a patient in a hospital room" width="612" height="344">
</div></section>

<div class="jump wrap"><a href="#welcome">Welcome</a><a href="#services">Services</a><a href="#glance">Departments</a><a href="#numbers">Our numbers</a><a href="#news">News</a><a href="#hours">Visiting hours</a></div>

<section class="wrap sec welcome" id="welcome">
  <img src="img/building.jpg" alt="Illustration of the hospital building" width="498" height="350">
  <div>
    <h2>Welcome to <?= e(SITE_NAME) ?></h2>
    <p>We are a hospital in Alexandria that tries to do the simple things well: listen first, explain clearly, and never make you feel like a number. Our doctors, nurses and reception team work together so you spend less time worrying about the process and more time getting better.</p>
    <a class="btn alt" href="about.php#vision">Read our vision</a><a class="btn alt" href="about.php#story">About us</a>
  </div>
</section>

<section class="wrap sec" id="services">
  <h2>How can we help?</h2>
  <div class="grid">
    <a class="card svc" href="departments.php#cardiology"><img src="img/cardiology.png" alt="" width="64" height="64"><h3>Heart care</h3><p>Check-ups and blood-pressure care.</p></a>
    <a class="card svc" href="departments.php#neurology"><img src="img/neurology.png" alt="" width="64" height="64"><h3>Brain and nerves</h3><p>Migraines, dizziness and nerve pain.</p></a>
    <a class="card svc" href="departments.php#surgery"><img src="img/surgery.png" alt="" width="64" height="64"><h3>Surgery</h3><p>Planned and emergency operations.</p></a>
    <a class="card svc" href="departments.php#orthopedics"><img src="img/orthopedics.png" alt="" width="64" height="64"><h3>Bones and joints</h3><p>From sprains to replacements.</p></a>
  </div>
</section>

<section class="wrap sec" id="glance">
  <h2>Departments at a glance</h2>
  <div class="scroll"><table>
    <tr><th>Department</th><th>We help with</th><th>Doctor</th><th>Go to</th></tr>
    <?php foreach ($deps as $key => $d):
      $names = q("SELECT name FROM users WHERE role='doctor' AND speciality=?", [$d[0]])->fetchAll(PDO::FETCH_COLUMN); ?>
      <tr><td><b><?= $d[0] ?></b></td><td><?= $d[1] ?></td>
      <td><?= $names ? e('Dr. ' . implode(', Dr. ', $names)) : 'to be announced' ?></td>
      <td><a href="departments.php#<?= $key ?>">Department</a> &middot; <a href="doctors.php#doctor-table">Doctors</a> &middot; <a href="contact.php">Book a visit</a></td></tr>
    <?php endforeach ?>
  </table></div>
</section>

<section class="soft" id="numbers"><div class="wrap sec">
  <div class="grid">
    <?php foreach ($n as $label => $v): ?>
      <div class="stat"><b data-n="<?= (int)$v ?>">0</b><?= e($label) ?></div>
    <?php endforeach ?>
  </div>
</div></section>

<section class="wrap sec" id="news">
  <h2>Latest news</h2>
  <div class="scroll"><table>
    <tr><th>Date</th><th>Headline</th><th>Details</th></tr>
    <?php foreach ($news as $x): ?>
      <tr><td><?= e(date('j M Y', strtotime($x['created']))) ?></td><td><b><?= e($x['title']) ?></b></td><td><?= e($x['body']) ?></td></tr>
    <?php endforeach ?>
    <?php if (!$news): ?><tr><td colspan="3">No news yet.</td></tr><?php endif ?>
  </table></div>
  <p><a href="about.php">More about us</a> &middot; <a href="departments.php#prices">Our prices</a> &middot; <a href="contact.php">Ask us a question</a></p>
</section>

<section class="wrap sec" id="hours">
  <h2>Opening and visiting hours</h2>
  <p class="today">Today is <span id="today"><?= date('l j F Y') ?></span>.</p>
  <div class="emer">
    <img src="img/emergency.jpg" alt="The emergency entrance of the hospital" width="678" height="452">
    <div class="alert">Emergency? Call <b>123</b> or come straight to our 24/7 emergency entrance.</div>
  </div>
  <div class="scroll"><table>
    <tr><th>Service</th><th>When</th></tr>
    <tr><td>Emergency</td><td>24 hours, every day</td></tr>
    <tr><td>Outpatient clinics</td><td>Saturday to Thursday, 9 AM to 9 PM</td></tr>
    <tr><td>Visiting hours (wards)</td><td>Every day, 4 PM to 8 PM</td></tr>
    <tr><td>Pharmacy</td><td>Every day, 8 AM to midnight</td></tr>
  </table></div>
</section>
<?php require 'includes/footer.php'; ?>
