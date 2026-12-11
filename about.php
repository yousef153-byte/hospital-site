<?php $page = 'about'; $title = 'About Us'; require 'includes/header.php';
$reviews = q('SELECT * FROM reviews ORDER BY id DESC')->fetchAll();
$n = [
  'doctors' => q("SELECT COUNT(*) FROM users WHERE role='doctor'")->fetchColumn(),
  'nurses' => q("SELECT COUNT(*) FROM users WHERE role='nurse'")->fetchColumn(),
  'rooms' => q('SELECT COUNT(*) FROM rooms')->fetchColumn(),
];
$avg = $reviews ? array_sum(array_column($reviews, 'stars')) / count($reviews) : 0; ?>
<div class="wrap sec" id="top">
  <h1>About <?= e(SITE_NAME) ?></h1>
  <div class="jump">
    <a href="#story">Who we are</a><a href="#vision">Our Vision</a><a href="#mission">Our Mission</a><a href="#facilities">Our facilities</a><a href="#reviews">Patient Reviews</a><a href="doctors.php">Meet the doctors</a>
  </div>

  <section class="part" id="story">
    <div class="two">
      <img src="img/building.jpg" alt="Illustration of the hospital building" width="498" height="350">
      <div>
        <h2>Who we are</h2>
        <p><?= e(SITE_NAME) ?> is a hospital in Alexandria built around one idea: people should feel looked after, not processed.</p>
        <p>From the first phone call to the day you go home, we want you to know who is treating you, what is happening next and what it will cost.</p>
        <a href="departments.php">See our departments</a>
        <div class="scroll"><table>
          <tr><th>Our hospital</th><th>Number</th><th>More</th></tr>
          <tr><td>Doctors</td><td><?= (int)$n['doctors'] ?></td><td><a href="doctors.php#doctor-table">Meet them</a></td></tr>
          <tr><td>Nurses</td><td><?= (int)$n['nurses'] ?></td><td><a href="doctors.php#nurses">Nursing team</a></td></tr>
          <tr><td>Departments</td><td>4</td><td><a href="departments.php">See all</a></td></tr>
          <tr><td>Patient rooms</td><td><?= (int)$n['rooms'] ?></td><td><a href="#facilities">Our facilities</a></td></tr>
        </table></div>
      </div>
    </div>
  </section>

  <section class="part" id="vision">
    <div class="two">
      <div>
        <h2>Our Vision</h2>
        <p class="big">To be the hospital our community trusts first: where every patient is listened to, every price is clear, and every team member is proud of the care they give.</p>
        <ul class="ticks">
          <li><b>Listen first.</b> We hear your story before we treat it.</li>
          <li><b>Be clear.</b> Simple explanations and a price list you can read.</li>
          <li><b>Keep improving.</b> We keep learning so care gets safer every year.</li>
        </ul>
      </div>
      <img src="img/atrium.jpg" alt="A bright hospital entrance hall with a spiral staircase" width="480" height="359">
    </div>
    <a href="#top">Back to top</a>
  </section>

  <section class="part" id="mission">
    <div class="two">
      <img src="img/nurse.jpg" alt="A nurse smiling at a patient" width="612" height="344">
      <div>
        <h2>Our Mission</h2>
        <p class="big">To give every patient safe, respectful and affordable care, every day, whoever they are.</p>
        <ul class="ticks">
          <li><b>Safe.</b> Careful checks and clear hand-overs between our teams.</li>
          <li><b>Respectful.</b> Patients and families are part of every decision.</li>
          <li><b>Affordable.</b> Honest prices, shown before treatment. <a href="departments.php#prices">See the prices</a>.</li>
        </ul>
      </div>
    </div>
    <a href="#top">Back to top</a>
  </section>

  <section class="part" id="facilities">
    <h2>Our facilities</h2>
    <div class="grid">
      <div class="card"><img src="img/room.jpg" alt="A bright patient room" width="612" height="408"><h3>Patient rooms</h3><p>Bright, quiet rooms where patients can rest.</p></div>
      <div class="card"><img src="img/icu.jpg" alt="A hospital bed with a monitor" width="612" height="408"><h3>Intensive care</h3><p>Monitored beds for patients who need extra attention.</p></div>
      <div class="card"><img src="img/surgery-room.jpg" alt="An operating room" width="612" height="344"><h3>Operating room</h3><p>Equipped for planned and emergency surgery.</p></div>
    </div>
    <a href="#top">Back to top</a>
  </section>

  <section class="part" id="reviews">
    <h2>Patient Reviews</h2>
    <?php if ($reviews): ?>
      <p class="avg"><b><?= number_format($avg, 1) ?></b> out of 5, from <?= count($reviews) ?> review<?= count($reviews) == 1 ? '' : 's' ?></p>
      <div class="grid">
        <?php foreach ($reviews as $r): ?>
          <div class="card"><div class="stars"><?= str_repeat('★', (int)$r['stars']) . str_repeat('☆', 5 - (int)$r['stars']) ?></div>
            <p><?= e($r['comment']) ?></p><small><?= e($r['name']) ?>, <?= e(date('j M Y', strtotime($r['created']))) ?></small></div>
        <?php endforeach ?>
      </div>
    <?php else: ?>
      <p>No reviews yet.</p>
    <?php endif ?>
    <p>Were you our patient? <a href="contact.php">Send us a message</a> and tell us how it went.</p>
    <a href="#top">Back to top</a>
  </section>
</div>
<?php require 'includes/footer.php'; ?>
