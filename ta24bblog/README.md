# TA24B Blog — installation from scratch

This is the Laravel blog for the TA24B coursework. It lives in the `ta24bblog/` subfolder of the `learnphp` repository. The plain PHP project in the repository root is a separate application with its own database and server.

The starting point is [Kasparsu/ta24bblog](https://github.com/Kasparsu/ta24bblog), commit `e8efd78`. This version adds a Bootstrap-style primary button made entirely from Tailwind utility classes at `/buttons`.

## 1. Install the required programs

| Program | Version / purpose |
| --- | --- |
| Visual Studio Code | Edit the project files. |
| Git | Clone the repository and save commits. |
| PHP | Use PHP 8.5 to match the committed dependency lockfile and the classroom environment. |
| Composer | Composer 2; installs PHP dependencies. |
| Node.js | Node.js 24 or newer; used by the Vite/concurrently tools. |
| Bun | Bun 1.4 or newer; installs frontend dependencies and runs frontend scripts. |

On Windows, run these commands in PowerShell:

```powershell
winget install --id Microsoft.VisualStudioCode --exact
winget install --id Git.Git --exact
winget install --id PHP.PHP.8.5 --exact
winget install --id OpenJS.NodeJS.LTS --exact
```

Install Composer using [Composer-Setup.exe from the official website](https://getcomposer.org/download/). When the installer asks for PHP, select the installed `php.exe`. You can find it with `where.exe php`.

Close and reopen the terminal after installation, then install Bun:

```powershell
npm install --global bun
```

Alternatively, follow the [official Bun installation instructions](https://bun.sh/docs/installation). On macOS or Linux, install the same tools using their official installers or your package manager. The project commands below work in Git Bash, PowerShell, and a Unix shell unless marked otherwise.

Verify the tools before continuing:

```bash
code --version
git --version
php -v
composer --version
node --version
bun --version
```

## 2. Enable PHP extensions

Find the configuration file used by the terminal:

```bash
php --ini
```

Open the file shown as **Loaded Configuration File** in VS Code. If no file is loaded, copy `php.ini-development` to `php.ini` inside the PHP installation directory. On Windows, check that `extension_dir` points to the PHP `ext` directory (the bundled `extension_dir = "ext"` setting normally works).

Enable these existing lines by removing the leading semicolon. Do not add a second copy of an already enabled extension:

```ini
extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_sqlite
extension=sqlite3
extension=zip
```

Laravel also uses PHP's standard Ctype, DOM, Filter, Hash, JSON, PDO, Session, Tokenizer, and XML support. The official PHP build includes these. If you choose MySQL/MariaDB instead of SQLite, also enable `extension=pdo_mysql`.

Save `php.ini`, restart any running PHP servers, and check:

```bash
php -m
```

The list must include `pdo_sqlite` and `sqlite3` for the setup below. PHP extensions are separate from Composer packages.

## 3. Clone the repository and enter the Laravel folder

```bash
git clone https://github.com/ouihhb/learnphp.git
cd learnphp/ta24bblog
code .
```

If the repository is already on your computer, open a terminal in its `ta24bblog` folder instead. Run all remaining commands in that folder, where `artisan` and `composer.json` are located.

## 4. Install project dependencies

```bash
composer install
bun install
composer check-platform-reqs
```

Use the committed lockfiles; a fresh installation does not require `composer update`. Laravel detects `bun.lock` and uses Bun for its development frontend process. The dependencies are created in `vendor/` and `node_modules/`, which are excluded from Git.

## 5. Create and configure .env

Create your local environment file without overwriting an existing one:

```bash
php -r "file_exists('.env') || copy('.env.example', '.env');"
```

Open `.env` and set:

```dotenv
APP_NAME="TA24B Blog"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# Remove or comment out the existing DB_DATABASE=blog line.
# Leave DB_DATABASE unset to use database/database.sqlite.

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

The teacher's `.env.example` uses MariaDB. Change `DB_CONNECTION` and remove/comment out `DB_DATABASE=blog` for this SQLite setup. `DB_HOST`, `DB_PORT`, `DB_USERNAME`, and `DB_PASSWORD` are ignored by SQLite. Docker and a separate database server are not required for this option.

Create the empty database file and generate a unique application key for this new installation:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan config:clear
```

Keep `.env` local. Do not regenerate the key of an existing installation just to restart the app.

## 6. Run migrations

```bash
php artisan migrate
```

This creates the users, sessions, cache, jobs, and posts tables. The SQLite database is stored in `database/database.sqlite`, outside the public directory. It is not committed to Git. You can create an account through `/register` after starting the application; there is no shared default password.

## 7. Start the development environment

```bash
composer run dev
```

Keep the terminal open. This starts the Laravel development server, the queue listener, and the Vite frontend server through Bun. On Windows, Laravel uses `concurrently`; it does not require the Unix-only `pcntl` extension.

Open:

- Application: [http://localhost:8000](http://localhost:8000)
- Tailwind button assignment: [http://localhost:8000/buttons](http://localhost:8000/buttons)
- Registration: [http://localhost:8000/register](http://localhost:8000/register)

Use the Laravel URL, not Vite's port 5173. Stop the processes with **Ctrl+C**. The plain PHP application in the parent folder can run on port 8080 at the same time.

## 8. Check the button

The reusable component is `resources/views/components/bootstrap-primary-button.blade.php`; the demonstration page is `resources/views/buttons.blade.php`.

```blade
<x-bootstrap-primary-button>Primary</x-bootstrap-primary-button>
<x-bootstrap-primary-button disabled>Primary</x-bootstrap-primary-button>
```

The button uses only Tailwind utilities, with no Bootstrap stylesheet, `btn` classes, inline styles, or custom CSS rules. The surrounding starter navigation uses the teacher's existing daisyUI styles; the assignment button does not depend on them.

| State / property | Expected result |
| --- | --- |
| Normal | Blue `#0d6efd`, white text, 16px font, 24px line height. |
| Shape | 6px radius, 6px vertical and 12px horizontal padding, 1px border. |
| Hover | Darker background `#0b5ed7`. |
| Active | Press and hold: background `#0a58ca`. |
| Keyboard focus | Use Tab: a 4px blue focus ring appears. |
| Disabled | Faded to 65% opacity, skipped by Tab, cannot increase the click counter. |

Compare it with the [Bootstrap 5.3 buttons documentation](https://getbootstrap.com/docs/5.3/components/buttons/) and the [Tailwind state variants documentation](https://tailwindcss.com/docs/hover-focus-and-other-states).

## 9. Build and test

```bash
bun run build
php artisan test --compact
```

To run with compiled frontend assets instead of the Vite watcher, stop `composer run dev`, build the assets, and run:

```bash
php artisan serve
```

## Troubleshooting

- **Command not found:** reopen the terminal after installation and check that PHP, Composer, Node.js, and Bun are in `PATH`.
- **Could not find driver:** enable `pdo_sqlite` in the configuration reported by `php --ini`, then restart the server.
- **Database file does not exist:** remove the inherited `DB_DATABASE=blog` value, create `database/database.sqlite`, and run `php artisan config:clear`.
- **No application encryption key:** on a new installation, run `php artisan key:generate`.
- **No such table: sessions / cache / users:** run `php artisan migrate` in this Laravel folder.
- **Vite manifest missing / styles absent:** run `bun install` and then `composer run dev`, or use `bun run build` before `php artisan serve`.
- **Port 8000 already in use:** stop the other server, or set `SERVER_PORT=8001` and `APP_URL=http://localhost:8001` in `.env`, then restart `composer run dev`.

The setup uses local development settings. Application secrets, dependencies, databases, and generated build output are excluded from Git.
