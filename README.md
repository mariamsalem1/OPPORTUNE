# Opportune

A PHP/MySQL internship portal for students. Students browse and apply to roles, HR posts openings and reviews CVs, and recruiters manage listings.

## Stack

- PHP and MySQL (`webproj`)
- HTML/CSS/JS — shared styles in `assets/css/style.css`, nav in `assets/js/nav.js`

## Local setup

1. Copy this folder into your web root (for example `C:\xampp\htdocs\webproj` on XAMPP, or the WAMP `www` folder).
2. Start **Apache** and **MySQL**.
3. Create a MySQL database named `webproj`.
4. Open `http://localhost/webproj/login.php` (adjust the folder name if yours is different).

Default connection in `connection.php`:

| Setting  | Value     |
|----------|-----------|
| Host     | localhost |
| User     | root      |
| Password | *(empty)* |
| Database | webproj   |

Change these if your local MySQL user is different.

## Roles

Register on `login.php`, then sign in. Destinations:

| Role      | Lands on                    |
|-----------|-----------------------------|
| Student   | `finalhomepage (1).html`    |
| HR        | `finalhomepage.php`         |
| Recruiter | `dashboard (1).php`         |

- **Students** browse internships (`test.php`), apply with a CV (`job_offer.php`), and check status (`checkstatus.php`).
- **HR** posts roles (`postinternship.php`) and reviews requests (`viewrequests.php`).
- **Recruiters** post, delete, and view registered users from the dashboard.

## Database tables

There is no SQL dump in this repo. The app expects at least:

- `users` — Id, fname, lname, pass, dob, gender, education, email, country, city, role, note, profile_img
- `internships` — post_id, company_name, hr_name, job_description, qualifications, user_id
- `upload_cv` — cv_id, Id, cv
- `requests` — req_id, stud_id, post_id, cv_id, status

Create these in phpMyAdmin (or the MySQL CLI) before registering users or posting internships.

## Uploads

Profile photos go in `uploads/`. Application CVs go in `cv_uploads/`. Both folders are created at runtime and are gitignored.
