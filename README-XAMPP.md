# Online Train Reservation (XAMPP setup)

This folder is converted from WAMP to XAMPP.

## Setup steps

1. Copy the `Online-Train-Reservation` folder into `C:\xampp\htdocs\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` and import `database.sql`.
   This creates the database `train`, all tables, and sample data.
4. Open `http://localhost/Online-Train-Reservation/home.php` in your browser.

Default admin login from `database.sql`: username `admin`, password `admin123`.

## Database settings

All database connections use `config.php`:

| Setting | XAMPP default |
|---|---|
| Host | `localhost` |
| Port | `3306` |
| User | `root` |
| Password | (empty) |
| Database | `train` |

If you changed the MySQL port in XAMPP, edit `DB_PORT` in `config.php`.

## Changes made for XAMPP

- Replaced all removed `mysql_*` functions with `mysqli_*` functions
  (XAMPP PHP 8 does not support `mysql_*`).
- Added `config.php` and used it in every database connection.
- Changed old database name `Train` to `train`.
- Replaced placeholder credentials (`your_username`, `password`, `your_database`)
  with XAMPP defaults.
- Added `database.sql` with the full schema and sample data.

## Legacy files

Several files are old trial copies and are not part of the main flow
(`b.php`, `dad.php`, `cancel1.pjp.php`, `connect1.php`, `example.php`, `py.php`).
They are kept as they were, except for the XAMPP database fixes.
