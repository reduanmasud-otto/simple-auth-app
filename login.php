<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

requireGuest();

// ── Handle POST ───────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $errors = [];
    if (!$email)    $errors[] = 'Email is required.';
    if (!$password) $errors[] = 'Password is required.';

    if (!empty($errors)) {
        jsonResponse(['success' => false, 'errors' => $errors], 422);
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Generic error — no user enumeration
    if (!$user || !password_verify($password, $user['password'])) {
        jsonResponse(['success' => false, 'errors' => ['Invalid email or password.']], 401);
    }

    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];

    jsonResponse(['success' => true, 'redirect' => '/dashboard.php']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sign In — SimpleAuth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="/home.php" class="inline-flex items-center gap-2 text-2xl font-bold text-indigo-600">
                🔐 SimpleAuth
            </a>
            <p class="text-gray-500 text-sm mt-1">Welcome back!</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-lg p-8">

            <!-- Success flash -->
            <div id="success-box" class="hidden mb-5 bg-green-50 border border-green-200 rounded-xl p-4 text-green-700 text-sm font-medium">
                ✅ Signed in! Redirecting…
            </div>

            <!-- Error box -->
            <div id="error-box" class="hidden mb-5 bg-red-50 border border-red-200 rounded-xl p-4">
                <ul id="error-list" class="text-red-600 text-sm space-y-1 list-disc list-inside"></ul>
            </div>

            <form id="login-form" class="space-y-5" novalidate>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="email">Email Address</label>
                    <input id="email" name="email" type="email" placeholder="john@example.com" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"/>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="password">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" placeholder="Your password" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 transition pr-12"/>
                        <button type="button" id="toggle-pw"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 text-lg leading-none"
                            aria-label="Toggle password">👁</button>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" id="submit-btn"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition text-sm disabled:opacity-60">
                    Sign In
                </button>

            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Don't have an account?
                <a href="/register.php" class="text-indigo-600 hover:text-indigo-700 font-semibold">Register</a>
            </p>
        </div>
    </div>

    <script>
        const form       = document.getElementById('login-form');
        const errBox     = document.getElementById('error-box');
        const errList    = document.getElementById('error-list');
        const successBox = document.getElementById('success-box');
        const btn        = document.getElementById('submit-btn');
        const togglePw   = document.getElementById('toggle-pw');
        const pwField    = document.getElementById('password');

        togglePw.addEventListener('click', () => {
            const show = pwField.type === 'password';
            pwField.type     = show ? 'text' : 'password';
            togglePw.textContent = show ? '🙈' : '👁';
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errBox.classList.add('hidden');
            successBox.classList.add('hidden');
            errList.innerHTML = '';
            btn.disabled = true;
            btn.textContent = 'Signing in…';

            try {
                const res  = await fetch('/login.php', { method: 'POST', body: new FormData(form) });
                const data = await res.json();
                if (data.success) {
                    successBox.classList.remove('hidden');
                    setTimeout(() => window.location.href = data.redirect, 600);
                } else {
                    errList.innerHTML = data.errors.map(e => `<li>${e}</li>`).join('');
                    errBox.classList.remove('hidden');
                }
            } catch {
                errList.innerHTML = '<li>Something went wrong. Please try again.</li>';
                errBox.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Sign In';
            }
        });
    </script>

</body>
</html>
