# Scholarship Application Management System

A PHP and MySQL web application for publishing scholarship programs, accepting student applications, tracking application status, and managing admissions from an administrator dashboard.

## Features

### Student portal
- Browse open scholarship programs
- Search scholarships by program or sponsor
- View award amounts, GPA requirements, available slots, and deadlines
- Submit applications with duplicate-application protection
- Check application status with a student ID and email address

### Administrator portal
- Dashboard with application and award totals
- Create, edit, and close scholarship programs
- Search, filter, sort, print, and export application records
- Review applicant details and GPA eligibility
- Approve, reject, or reset applications
- Delete applications and scholarships with database safety checks

## Tech stack

- PHP
- MySQL / MariaDB
- MySQLi
- HTML5
- CSS
- JavaScript
- Bootstrap 5

## Project structure

```text
scholarship/
├── assets/
│   ├── css/
│   └── js/
├── partials/
├── student/
│   ├── apply.php
│   ├── scholarship.php
│   └── track.php
├── database.sql
├── db_connect.php
├── index.php
├── login.php
└── admin_dashboard.php
```

## Requirements

- XAMPP or another Apache/PHP/MySQL environment
- PHP 7.4 or newer
- MySQL 5.7+ or MariaDB 10.3+
- PHP `mysqli` extension enabled

## Installation

### 1. Place the project

Copy the project folder into the XAMPP web directory:

```text
C:\xampp\htdocs\scholarship
```

### 2. Start the services

In the XAMPP Control Panel, start **Apache** and **MySQL**.

### 3. Create and import the database

1. Open `http://localhost/phpmyadmin`
2. Create a database named `scholarship_db`
3. Open the database
4. Choose **Import**
5. Select `database.sql`
6. Click **Import**

The SQL file creates the required tables and inserts sample scholarships and applications. It also creates an administrator account.

### 4. Configure the database connection

Update the local database settings in `db_connect.php`:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "scholarship_db";
```

When deploying to a hosted environment, replace these values with the database credentials provided by the hosting service.

> `db_connect.php` currently contains sample hosting credentials. Replace them before deployment and never commit real database passwords to source control.

### 5. Open the application

- Student portal: `http://localhost/scholarship/`
- Administrator login: `http://localhost/scholarship/login.php`

## Default administrator account

```text
Username: admin
Password: admin123
```

Change the password after installation. To generate a new password hash, run:

```php
php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT), PHP_EOL;"
```

Then update the `password` value in the `users` table.

## GPA convention

Applications use the Philippine 1.00–5.00 GPA scale:

- `1.00` is the highest possible GPA
- `5.00` is the lowest possible GPA
- An application is eligible when its GPA is equal to or lower than the scholarship's `max_gpa`

For example, a scholarship with a `1.50` maximum requires an applicant GPA of `1.50` or better.

## Application workflow

1. An administrator creates a scholarship program.
2. A student submits an application.
3. The application starts with `Pending` status.
4. The administrator reviews the applicant and GPA eligibility.
5. The administrator marks the application as `Pending`, `Approved`, or `Rejected`.
6. The student checks the final status using the student ID and email address used in the application.

## Security notes

- Database credentials should not be shared or committed.
- Use strong administrator passwords.
- Run the application over HTTPS when deployed publicly.
- Keep PHP and MySQL/MariaDB up to date.
- Restrict access to database administration tools in production.
