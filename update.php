<?php
// Run ONCE in the browser (yoursite/update.php), then delete this file.
// It adds the missing nurses (and any missing table or column) WITHOUT erasing your data.
// Usernames that already exist are skipped, so running it twice is safe.
require_once __DIR__ . '/includes/functions.php';

// tables and columns that newer versions of the site need
db()->exec("CREATE TABLE IF NOT EXISTS reviews(id INT AUTO_INCREMENT PRIMARY KEY, patient_id INT NOT NULL UNIQUE, name VARCHAR(80), stars TINYINT NOT NULL, comment TEXT, created TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
if (!q("SHOW COLUMNS FROM users LIKE 'is_manager'")->fetch()) {
    db()->exec("ALTER TABLE users ADD COLUMN is_manager TINYINT DEFAULT 0");
    q("UPDATE users SET is_manager=1 WHERE username IN ('max','yousef')");
}

// the nurses (all with the password 1234)
$pass = password_hash('1234', PASSWORD_DEFAULT);
$nurses = [['Esraa', 'esraa'], ['John', 'john'], ['Bahaa Sultan', 'bahaa'], ['Abd Al Fattah', 'abdalfattah']];
$added = 0;
foreach ($nurses as $n) {
    $added += q('INSERT IGNORE INTO users(name,role,speciality,salary,username,password) VALUES(?,?,?,?,?,?)', [$n[0], 'nurse', null, 4500, $n[1], $pass])->rowCount();
}

// the old news item talked about a patient login that no longer exists
q("UPDATE news SET title='Welcome to our new website', body='Find your doctor, see our departments and prices, and send us a message from the Contact page.' WHERE title='Welcome to our patient portal'");

echo '<p style="font:18px Arial">Done. Added ' . $added . ' nurse(s). <b>Delete update.php from the server now.</b> <a href="doctors.php#nurses">See the nurses</a></p>';
