# FootManager — PHP / MySQL

A starter football club management application for a PHP/MySQL course project.

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8+
- VS Code (recommended)

## Installation
1. Copy the `FootManager` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select `sql/base.sql`, then click **Go**.
5. Check `config/database.php`. Default XAMPP credentials are `root` with an empty password.
6. Open `http://localhost/FootManager/`.

## Test
- Register a new account at `/register.php`.
- Log in at `/login.php`.
- Open Players to list, add, edit and delete players.
- Teams page shows seeded teams and player counts.

## Included
- PDO connection with exceptions and native prepared statements.
- Registration and login using `password_hash()` / `password_verify()`.
- Session-based login.
- CSRF tokens on POST forms.
- Player CRUD (Create, Read, Update, Delete).
- Teams list and sample data.

## Important project work still to complete
This is a starter foundation, not a finished final submission. Complete and test:
- Matches CRUD (currently only sample data and database table).
- Role-based admin authorization and protected admin pages.
- Stronger validation and user-facing error handling.
- Audit and AI usage documentation based on your actual work.
- Team collaboration and Git commit history.
- Review security and test database import on a clean database.

## Database
The SQL export is in `sql/base.sql`. It creates 4 tables and inserts 10 sample players.
