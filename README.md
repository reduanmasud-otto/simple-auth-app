# 🔐 SimpleAuth (PHP)

A simple, clean login & registration web app built with **pure PHP**, PDO SQLite, and Tailwind CSS. No frameworks. No Composer. Just PHP.

## Features

- ✅ User registration with server-side validation
- ✅ Login with `password_verify()` (bcrypt)
- ✅ Session-based authentication
- ✅ Protected dashboard route
- ✅ Password show/hide toggle
- ✅ Friendly inline error messages
- ✅ Landing page with feature grid
- ✅ SQLite database (zero config)
- ✅ `.htaccess` for Apache deployment

## Stack

| Layer    | Tech                            |
|----------|---------------------------------|
| Language | PHP 8.x                         |
| Database | SQLite via PDO                  |
| Auth     | `password_hash()` + PHP sessions|
| Styles   | Tailwind CSS (CDN)              |

## Getting Started

### Option 1 — PHP Built-in Server (quickest)

```bash
git clone https://github.com/reduanmasud-otto/simple-auth-app
cd simple-auth-app
php -S localhost:8000
```

Open: <http://localhost:8000>

### Option 2 — Apache / cPanel / Shared Hosting

1. Upload all `.php` files + `.htaccess` to your `public_html`
2. Make sure `data/` folder is writable: `chmod 755 data/`
3. Visit your domain

> **Note:** The `data/app.db` SQLite file is created automatically on first visit.

## Routes

| File              | URL           | Description              |
|-------------------|---------------|--------------------------|
| `index.php`       | `/`           | Redirect based on auth   |
| `home.php`        | `/home.php`   | Public landing page      |
| `register.php`    | `/register.php` | Register form + handler |
| `login.php`       | `/login.php`  | Login form + handler     |
| `dashboard.php`   | `/dashboard.php` | Protected user page   |
| `logout.php`      | `/logout.php` | Destroy session          |

## File Structure

```
simple-auth-app/
├── index.php          Entry point (smart redirect)
├── home.php           Landing page
├── register.php       Registration (GET + POST)
├── login.php          Login (GET + POST)
├── dashboard.php      Protected dashboard
├── logout.php         Logout handler
├── db.php             PDO SQLite connection
├── auth.php           Session helpers
├── .htaccess          Apache rewrite rules
└── data/              SQLite DB (auto-created, gitignored)
```
