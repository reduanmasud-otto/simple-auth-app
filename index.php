<?php
require_once __DIR__ . '/auth.php';
// Entry point — redirect based on auth state
header('Location: ' . (isLoggedIn() ? '/dashboard.php' : '/home.php'));
exit;
