<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

requireGuest(); // redirect to dashboard if already logged in

// ── Handle POST ───────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name             = trim($_POST['name'] ?? '');
    $email            = strtolower(trim($_POST['email'] ?? ''));
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];

    if (strlen($name) < 2)                  $errors[] = 'Name must be at least 2 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
    if (strlen($password) < 6)              $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm_password)    $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check duplicate email
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already registered.';
        }
    }

    if (!empty($errors)) {
        jsonResponse(['success' => false, 'errors' => $errors], 422);
    }

    // Create user
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $hash]);

    $_SESSION['user_id']   = $pdo->lastInsertId();
    $_SESSION['user_name'] = $name;

    jsonResponse(['success' => true, 'redirect' => '/dashboard.php']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Register — SimpleAuth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="/home.php" class="inline-flex items-center gap-2 text-2xl font-bold text-indigo-600">
                🔐 SimpleAuth
            </a>
            <p class="text-gray-500 text-sm mt-1">Create your free account</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-lg p-8">

            <!-- Error box -->
            <div id="error-box" class="hidden mb-5 bg-red-50 border border-red-200 rounded-xl p-4">
                <ul id="error-list" class="text-red-600 text-sm space-y-1 list-disc list-inside"></ul>
            </div>

            <form id="register-form" class="space-y-5" novalidate>

                <!-- Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="name">Full Name</label>
                    <input id="name" name="name" type="text" placeholder="John Doe" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"/>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="email">Email Address</label>
                    <input id="email" name="email" type="email" placeholder="john@example.com" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"/>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Min. 6 characters" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"/>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="confirm_password">Confirm Password</label>
                    <input id="confirm_password" name="confirm_password" type="password" placeholder="Repeat your password" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"/>
                </div>

                <!-- Submit -->
                <button type="submit" id="submit-btn"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition text-sm disabled:opacity-60">
                    Create Account
                </button>

            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Already have an account?
                <a href="/login.php" class="text-indigo-600 hover:text-indigo-700 font-semibold">Sign in</a>
            </p>
        </div>
    </div>

    <script>
        const form    = document.getElementById('register-form');
        const errBox  = document.getElementById('error-box');
        const errList = document.getElementById('error-list');
        const btn     = document.getElementById('submit-btn');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errBox.classList.add('hidden');
            errList.innerHTML = '';
            btn.disabled = true;
            btn.textContent = 'Creating account…';

            try {
                const res  = await fetch('/register.php', { method: 'POST', body: new FormData(form) });
                const data = await res.json();
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    errList.innerHTML = data.errors.map(e => `<li>${e}</li>`).join('');
                    errBox.classList.remove('hidden');
                }
            } catch {
                errList.innerHTML = '<li>Something went wrong. Please try again.</li>';
                errBox.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Create Account';
            }
        });
    </script>

</body>
</html>
