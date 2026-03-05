<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SimpleAuth — Secure Login Made Easy</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white">

    <!-- Nav -->
    <nav class="border-b border-white/10 px-6 py-4">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <span class="text-xl font-bold text-indigo-400">🔐 SimpleAuth</span>
            <div class="flex items-center gap-3">
                <?php if (isLoggedIn()): ?>
                    <a href="/dashboard.php"
                       class="text-sm bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-2 rounded-lg transition">
                        Dashboard
                    </a>
                <?php else: ?>
                    <a href="/login.php"
                       class="text-sm text-gray-300 hover:text-white transition px-4 py-2 rounded-lg">
                        Sign In
                    </a>
                    <a href="/register.php"
                       class="text-sm bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-2 rounded-lg transition">
                        Get Started Free
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="py-24 px-6 text-center">
        <div class="max-w-3xl mx-auto">
            <div class="inline-block bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 text-sm px-4 py-1.5 rounded-full mb-6">
                ✨ Simple. Secure. Fast.
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
                Auth that just<br/>
                <span class="text-indigo-400">works.</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-xl mx-auto mb-10">
                SimpleAuth gives you a clean, secure login and registration system
                out of the box. No configuration nightmares. No bloat. Pure PHP.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="/register.php"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-4 rounded-xl text-base transition shadow-[0_0_30px_rgba(99,102,241,0.3)]">
                    Create Free Account →
                </a>
                <a href="/login.php"
                   class="border border-white/20 hover:border-white/40 text-gray-300 hover:text-white font-semibold px-8 py-4 rounded-xl text-base transition">
                    Sign In
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-20 px-6 border-t border-white/10">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-center text-2xl font-bold text-gray-200 mb-12">
                Everything you need, nothing you don't
            </h2>
            <div class="grid md:grid-cols-3 gap-6">

                <?php
                $features = [
                    ['🔒', 'Secure by Default',  'Passwords hashed with PHP\'s password_hash(). Sessions are server-side. No plain-text storage — ever.'],
                    ['⚡', 'Instant Setup',       'Clone and run. php -S localhost:8000 and you\'re live. SQLite means zero database configuration.'],
                    ['🎨', 'Clean UI',            'Tailwind CSS powered. Responsive on every screen. Easy to customise and make your own.'],
                    ['✅', 'Form Validation',     'Server-side validation with clear error messages. Duplicate email detection built in.'],
                    ['👁', 'Password Toggle',     'Show or hide the password while typing. Small UX detail that users actually appreciate.'],
                    ['🐘', 'Pure PHP',            'No frameworks, no Composer, no magic. Just plain PHP + SQLite you can read and understand.'],
                ];
                foreach ($features as [$icon, $title, $desc]):
                ?>
                <div class="bg-gray-900 border border-white/10 rounded-2xl p-6">
                    <div class="text-3xl mb-4"><?= $icon ?></div>
                    <h3 class="font-semibold text-white mb-2"><?= $title ?></h3>
                    <p class="text-gray-400 text-sm"><?= $desc ?></p>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-24 px-6 text-center border-t border-white/10">
        <div class="max-w-lg mx-auto">
            <h2 class="text-3xl font-bold mb-4">Ready to get started?</h2>
            <p class="text-gray-400 mb-8">Create your account in seconds. No credit card required.</p>
            <a href="/register.php"
               class="inline-block bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-4 rounded-xl text-base transition">
                Create Free Account →
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/10 py-6 text-center text-gray-600 text-sm">
        🔐 SimpleAuth — Built with Pure PHP, PDO SQLite &amp; Tailwind CSS
    </footer>

</body>
</html>
