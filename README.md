# Learn PHP — TA24B coursework

This repository contains two independent classroom applications:

| Folder | Application | Assignments |
| --- | --- | --- |
| Repository root | Plain PHP blog | Article CRUD and user CRUD at `/admin/articles` and `/admin/users`. |
| [`ta24bblog/`](ta24bblog/) | Laravel 13 blog | Bootstrap-style primary button using only Tailwind utilities, and a complete installation guide. |

Both projects are kept in this repository so their separate assignment commits are visible in one Git history. They run on separate ports and use separate databases.

## User CRUD

CRUD means **Create, Read, Update, Delete**. The user administration supports:

- Creating a user with a name, unique email, and hashed password.
- Listing users without exposing password hashes.
- Viewing one user's details.
- Editing the name/email, keeping the old password when the password fields are empty, or setting a new password.
- Deleting a user through a confirmed POST form with a CSRF token.
- Validation errors, missing-record responses, escaped output, and parameterized database queries.

Implementation:

- [`src/Controllers/UsersController.php`](src/Controllers/UsersController.php)
- [`src/Models/User.php`](src/Models/User.php)
- [`routes.php`](routes.php), using `Router::get()` and `Router::post()`
- [`views/users/`](views/users/)
- [`views/partials/admin-nav.php`](views/partials/admin-nav.php)

The article controller and views use the same structure as the user feature. The original World, U.S., Technology, and Forms pages remain available.

## Run the plain PHP project

Install Git and PHP 8.5. Enable `pdo_sqlite` and `sqlite3` in the configuration file shown by `php --ini`. The detailed [PHP installation and extension instructions](ta24bblog/README.md#2-enable-php-extensions) are included in the Laravel README.

```bash
git clone https://github.com/ouihhb/learnphp.git
cd learnphp
php database/setup.php
php -S localhost:8080 -t public public/index.php
```

If the repository is already cloned, open a terminal in its root and run the last two commands. Setup creates the tables and preserves existing records. No default account or password is seeded.

- Blog: [http://localhost:8080](http://localhost:8080)
- Articles: [http://localhost:8080/admin/articles](http://localhost:8080/admin/articles)
- Users: [http://localhost:8080/admin/users](http://localhost:8080/admin/users)

The SQLite database is stored at `database/learnphp.sqlite`, outside the public directory and excluded from Git. Keep the terminal open while using the app; stop it with Ctrl+C. These admin pages are for the local CRUD exercise and do not implement administrator authentication or roles.

### Optional MariaDB / MySQL

The default SQLite setup does not require Docker. To use an existing MySQL-compatible database instead, enable `pdo_mysql`, create an empty `learnphp` database, and set these environment variables in Git Bash using your own local credentials:

```bash
export LEARNPHP_DSN='mysql:host=127.0.0.1;port=3306;dbname=learnphp;charset=utf8mb4'
export LEARNPHP_DB_USER='your_database_user'
export LEARNPHP_DB_PASSWORD='your_database_password'
php database/setup.php
php -S localhost:8080 -t public public/index.php
```

The setup script selects `database/mysql.sql` for MySQL connections and `database/schema.sql` for SQLite connections. The plain PHP application reads process environment variables; it does not load a `.env` file.

### Regression checks

Enable PHP's `curl` extension as well as `pdo_sqlite`, then run:

```bash
php tests/crud.php
```

The test starts a temporary local PHP server, uses a disposable SQLite database, and checks 43 behaviors covering user/article CRUD, unique-email validation, password hashing and updates, escaping, CSRF, invalid IDs, and deletion. It never uses the project's database.

## Laravel button and installation-guide assignments

Follow the complete English [installation guide in ta24bblog/README.md](ta24bblog/README.md). It covers VS Code, Git, PHP, Composer, Node.js, Bun, PHP extensions, dependency installation, `.env`, the application key, migrations, and `composer run dev`.

Once installed:

```bash
cd ta24bblog
composer run dev
```

Open [http://localhost:8000/buttons](http://localhost:8000/buttons). The button is implemented in [`bootstrap-primary-button.blade.php`](ta24bblog/resources/views/components/bootstrap-primary-button.blade.php), with hover, active, keyboard focus, and disabled states. It uses Tailwind utility classes and does not load Bootstrap CSS.

## Teacher references and history

- Plain PHP structure: [Kasparsu/ta24blearnphp](https://github.com/Kasparsu/ta24blearnphp). The teacher currently calls article records `posts`; this repository uses `/admin/articles` and `ArticlesController` to match the assignment wording. The model/controller/view approach is adapted from that course project.
- Laravel starting point: [Kasparsu/ta24bblog](https://github.com/Kasparsu/ta24bblog), commit `e8efd78`.
- User controller/routes, list, details, forms, and deletion are recorded in separate commits. The Tailwind button and the installation guide each have their own commit.
