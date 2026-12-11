<?php
// Run in the browser (yoursite/install.php), then delete this file.
// WARNING: it erases every table and builds them again, so never run it after real data exists.
require_once __DIR__ . '/includes/functions.php';
foreach (['reviews', 'surgeries', 'patients', 'rooms', 'users', 'messages', 'news'] as $t) db()->exec("DROP TABLE IF EXISTS $t");
$sql = [
"CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, role ENUM('admin','doctor','nurse') NOT NULL, speciality VARCHAR(80), salary DECIMAL(10,2) DEFAULT 5000, is_manager TINYINT DEFAULT 0, username VARCHAR(40) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL)",
"CREATE TABLE rooms(id INT PRIMARY KEY, is_free TINYINT DEFAULT 1)",
"CREATE TABLE patients(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, history TEXT, doctor_id INT NULL, room_id INT NULL, fees DECIMAL(10,2) DEFAULT 200, username VARCHAR(40) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL)",
"CREATE TABLE surgeries(id INT AUTO_INCREMENT PRIMARY KEY, type VARCHAR(40), cost DECIMAL(10,2), patient_id INT NOT NULL, doctor_id INT NULL, room_id INT NULL, FOREIGN KEY(patient_id) REFERENCES patients(id) ON DELETE CASCADE)",
"CREATE TABLE reviews(id INT AUTO_INCREMENT PRIMARY KEY, patient_id INT NOT NULL UNIQUE, name VARCHAR(80), stars TINYINT NOT NULL, comment TEXT, created TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
"CREATE TABLE messages(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80), email VARCHAR(120), body TEXT, created TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
"CREATE TABLE news(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(120), body TEXT, created TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
];
foreach ($sql as $s) db()->exec($s);

$pass = password_hash('1234', PASSWORD_DEFAULT);
$users = [   // name, role, speciality, salary, username, is_manager (1 = manager)
    ['Max', 'admin', null, 10000, 'max', 1],
    ['Yousef', 'doctor', 'Neurology', 5000, 'yousef', 1],
    ['Hanin', 'doctor', 'Cardiology', 5000, 'hanin', 0],
    ['Rodina', 'doctor', 'General Surgery', 5000, 'rodina', 0],
    ['Leclerc', 'nurse', null, 4500, 'leclerc', 0],
    ['Esraa', 'nurse', null, 4500, 'esraa', 0],
    ['John', 'nurse', null, 4500, 'john', 0],
    ['Bahaa Sultan', 'nurse', null, 4500, 'bahaa', 0],
    ['Abd Al Fattah', 'nurse', null, 4500, 'abdalfattah', 0],
    ['Lewis Hamilton', 'doctor', 'Orthopedics', 5000, 'lewis', 0],
];
foreach ($users as $u) q('INSERT INTO users(name,role,speciality,salary,username,password,is_manager) VALUES(?,?,?,?,?,?,?)', [$u[0], $u[1], $u[2], $u[3], $u[4], $pass, $u[5]]);
for ($i = 1; $i <= 30; $i++) q('INSERT INTO rooms(id) VALUES(?)', [$i]);
$news = [
    ['New cardiology check-up days', 'Every first Saturday our cardiology team offers free blood-pressure checks in the main lobby.'],
    ['Flu season: what to know', 'Our doctors answer the questions we hear most about flu shots, symptoms and when to stay home.'],
    ['Welcome to our new website', 'Find your doctor, see our departments and prices, and send us a message from the Contact page.'],
];
foreach ($news as $n) q('INSERT INTO news(title,body) VALUES(?,?)', $n);
echo '<p style="font:18px Arial">Done. The database is ready. <b>Delete install.php from the server now.</b> <a href="index.php">Go to the site</a></p>';
