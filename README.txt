MAJLS ALNUWAAB - Web Development final project
==============================================
Stack: HTML, CSS, JavaScript, PHP (PDO), MySQL.   Font: Roboto (Arial as backup).

PAGES
Home, Departments, About Us (story, Our Vision, Our Mission, facilities, Patient Reviews), Doctors, Contact,
Log in, Patient page, Staff Portal.

RUN IT LOCALLY (XAMPP or VS Code + XAMPP)
1. Copy this folder to C:\xampp\htdocs\hospital and start Apache + MySQL.
2. In phpMyAdmin create an empty database called  hospital.
3. Open http://localhost/hospital/install.php   (it ERASES and rebuilds the tables).
4. Open http://localhost/hospital/  and delete install.php afterwards.

PUBLISH IT (free host such as InfinityFree)
1. Create a MySQL database in the host's panel and put its details in config.php.
2. Upload every file, visit yoursite/install.php once, then delete install.php.

ALREADY INSTALLED AN OLDER VERSION?
Open update.php once instead of install.php. It adds the missing nurses without erasing your data. Delete it afterwards.

ACCOUNTS (password 1234 for all)
Manager and doctor: yousef (Neurology)
Doctors: hanin (Cardiology), rodina (General Surgery), lewis (Lewis Hamilton, Orthopedics)
Other staff: max (admin and manager)
Nurses: leclerc, esraa, john, bahaa (Bahaa Sultan), abdalfattah (Abd Al Fattah)
Doctors and managers can change everything about patients, including discharging.
Only managers create staff accounts and see salaries. Nurses cannot discharge.
The login page is for staff only ("I work here").
Patients create their own account (and log in again later) on signup.php, linked from the login page and the footer.
Staff can also add a patient from Patients > Add a new patient.

REVIEWS
Patients write a review on their own page (Review your stay). It shows on About Us > Patient Reviews.
