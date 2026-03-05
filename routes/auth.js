const express  = require('express');
const bcrypt   = require('bcryptjs');
const path     = require('path');
const db       = require('../db');
const router   = express.Router();

// ── Helpers ───────────────────────────────────────────────────────────────────
const view = (name) => path.join(__dirname, '../views', name + '.html');

function requireAuth(req, res, next) {
    if (!req.session.userId) return res.redirect('/login');
    next();
}

// ── Home → redirect ───────────────────────────────────────────────────────────
router.get('/', (req, res) => {
    if (req.session.userId) return res.redirect('/dashboard');
    res.redirect('/home');
});

// ── Landing ───────────────────────────────────────────────────────────────────
router.get('/home', (req, res) => res.sendFile(view('home')));

// ── Register ──────────────────────────────────────────────────────────────────
router.get('/register', (req, res) => {
    if (req.session.userId) return res.redirect('/dashboard');
    res.sendFile(view('register'));
});

router.post('/register', async (req, res) => {
    const { name, email, password, confirm_password } = req.body;
    const errors = [];

    if (!name || name.trim().length < 2)       errors.push('Name must be at least 2 characters.');
    if (!email || !email.includes('@'))         errors.push('A valid email is required.');
    if (!password || password.length < 6)       errors.push('Password must be at least 6 characters.');
    if (password !== confirm_password)          errors.push('Passwords do not match.');

    if (errors.length) {
        return res.status(400).json({ success: false, errors });
    }

    // Check duplicate email
    const existing = db.prepare('SELECT id FROM users WHERE email = ?').get(email.toLowerCase());
    if (existing) {
        return res.status(409).json({ success: false, errors: ['Email is already registered.'] });
    }

    const hash = await bcrypt.hash(password, 10);
    const result = db.prepare(
        'INSERT INTO users (name, email, password) VALUES (?, ?, ?)'
    ).run(name.trim(), email.toLowerCase(), hash);

    req.session.userId   = result.lastInsertRowid;
    req.session.userName = name.trim();

    res.json({ success: true, redirect: '/dashboard' });
});

// ── Login ─────────────────────────────────────────────────────────────────────
router.get('/login', (req, res) => {
    if (req.session.userId) return res.redirect('/dashboard');
    res.sendFile(view('login'));
});

router.post('/login', async (req, res) => {
    const { email, password } = req.body;
    const errors = [];

    if (!email) errors.push('Email is required.');
    if (!password) errors.push('Password is required.');
    if (errors.length) return res.status(400).json({ success: false, errors });

    const user = db.prepare('SELECT * FROM users WHERE email = ?').get(email.toLowerCase());
    if (!user) {
        return res.status(401).json({ success: false, errors: ['Invalid email or password.'] });
    }

    const match = await bcrypt.compare(password, user.password);
    if (!match) {
        return res.status(401).json({ success: false, errors: ['Invalid email or password.'] });
    }

    req.session.userId   = user.id;
    req.session.userName = user.name;

    res.json({ success: true, redirect: '/dashboard' });
});

// ── Dashboard ─────────────────────────────────────────────────────────────────
router.get('/dashboard', requireAuth, (req, res) => {
    // Inline dashboard — no separate view needed
    const user = db.prepare('SELECT name, email, created_at FROM users WHERE id = ?').get(req.session.userId);
    res.send(`<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard — SimpleAuth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center p-6">
    <div class="bg-white rounded-2xl shadow-md p-8 max-w-md w-full text-center">
        <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
            👋
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Welcome, ${user.name}!</h1>
        <p class="text-gray-500 text-sm mb-6">${user.email}</p>
        <p class="text-xs text-gray-400 mb-8">Member since ${new Date(user.created_at).toLocaleDateString()}</p>
        <a href="/logout" class="inline-block bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-2 rounded-lg text-sm transition">
            Sign out
        </a>
    </div>
</body>
</html>`);
});

// ── Logout ────────────────────────────────────────────────────────────────────
router.get('/logout', (req, res) => {
    req.session.destroy(() => res.redirect('/login'));
});

module.exports = router;
