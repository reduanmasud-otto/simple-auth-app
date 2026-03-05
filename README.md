# 🔐 SimpleAuth

A simple, clean login & registration web app built with Node.js, Express, SQLite and Tailwind CSS.

## Features

- ✅ User registration with validation
- ✅ Login with bcrypt password check
- ✅ Session-based auth (express-session)
- ✅ Password show/hide toggle
- ✅ Friendly error messages
- ✅ Protected dashboard route
- ✅ Landing page
- ✅ SQLite (zero config database)

## Stack

| Layer      | Tech              |
|------------|-------------------|
| Server     | Node.js + Express |
| Database   | SQLite (better-sqlite3) |
| Auth       | bcryptjs + express-session |
| Styles     | Tailwind CSS (CDN) |

## Getting Started

```bash
# 1. Install dependencies
npm install

# 2. Run the server
npm start

# 3. Open in browser
open http://localhost:3000
```

## Routes

| Route        | Method | Description                  |
|-------------|--------|------------------------------|
| `/home`     | GET    | Landing page                 |
| `/register` | GET    | Registration form            |
| `/register` | POST   | Create account (JSON)        |
| `/login`    | GET    | Login form                   |
| `/login`    | POST   | Authenticate user (JSON)     |
| `/dashboard`| GET    | Protected user dashboard     |
| `/logout`   | GET    | Destroy session + redirect   |
