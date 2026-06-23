# BIT3208 — Week 7: Authentication

PHP/MySQL authentication system built on XAMPP, covering three progressive tasks.

---

## Task 1: Student Login

Register and log in as a student. Credentials are stored with `password_hash()` and verified with `password_verify()`. Session is namespaced to `t1` to avoid conflicts with other tasks.

![Student Login](screenshots/student-login.png)

---

## Task 2: Employee Login

Same auth flow but targeting the `employees` table with department/position fields. Session namespaced to `t2`.

![Employee Login](screenshots/employee-login.png)

---

## Task 3: Multi-User Auth (Roles)

Single login form that authenticates against a shared `users` table with three roles: **Admin**, **Lecturer**, and **Student**. Admin is pre-seeded; other roles self-register with role selection at sign-up.

![Multi-User Login](screenshots/multiuser-login.png)
![Multi-User Registration](screenshots/multi-user_registration.png)

---

## Tech Stack

- PHP 8, MySQL, XAMPP
- PDO for all DB queries (prepared statements)
- `password_hash` / `password_verify` for secure credential storage
- Shared session helpers in `includes/auth.php`
