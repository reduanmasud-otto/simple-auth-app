<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

requireAuth();

$stmt = $pdo->prepare('SELECT name, email, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$joinDate = date('F j, Y', strtotime($user['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard — SimpleAuth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex flex-col items-center justify-center p-6">

    <div class="bg-white rounded-2xl shadow-md p-8 max-w-md w-full">

        <!-- Avatar -->
        <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-5 text-3xl font-bold text-indigo-600">
            <?= strtoupper(substr($user['name'], 0, 1)) ?>
        </div>

        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">
                Welcome, <?= htmlspecialchars($user['name']) ?>!
            </h1>
            <p class="text-gray-500 text-sm"><?= htmlspecialchars($user['email']) ?></p>
            <p class="text-xs text-gray-400 mt-1">Member since <?= $joinDate ?></p>
        </div>

        <!-- Info cards -->
        <div class="grid grid-cols-2 gap-3 mb-6">
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-indigo-600">✅</div>
                <div class="text-xs text-gray-500 mt-1">Authenticated</div>
            </div>
            <div class="bg-green-50 border border-green-100 rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-green-600">🔒</div>
                <div class="text-xs text-gray-500 mt-1">Session Active</div>
            </div>
        </div>

        <a href="/logout.php"
           class="block w-full text-center bg-red-500 hover:bg-red-600 text-white font-semibold py-3 rounded-xl transition text-sm">
            Sign Out
        </a>
    </div>

</body>
</html>
