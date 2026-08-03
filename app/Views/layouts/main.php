<?php use App\Core\Session; ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Job Application Tracker</title>
    <link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
</head>
<body>

<header class="topbar">
    <b>Job Application Tracker</b>
    <nav>
        <?php if (Session::has('user_id')): ?>
            <span>Hi, <?= htmlspecialchars(Session::get('user_name')) ?></span>
            <a href="<?= url('/logout') ?>">Logout</a>
        <?php else: ?>
            <a href="<?= url('/login') ?>">Login</a>
            <a href="<?= url('/register') ?>">Register</a>
        <?php endif; ?>
        <button id="themeToggle" type="button">🌓</button>
    </nav>
</header>

<main class="container">
    <?= $content ?>
</main>

<script>
    const btn = document.getElementById('themeToggle');
    const html = document.documentElement;
    const saved = localStorage.getItem('theme');
    if (saved) html.setAttribute('data-theme', saved);

    btn.addEventListener('click', () => {
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
    });
</script>
</body>
</html>