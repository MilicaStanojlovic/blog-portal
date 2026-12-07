<!DOCTYPE html>
<html lang="sr-Latn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Hronika') ?> — Hronika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;0,8..60,700;1,8..60,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <div class="site-header__top">
            <a href="<?= BASE_URL ?>/" class="site-logo">Hronika<span>.</span></a>

            <form action="<?= BASE_URL ?>/pretraga" method="get" class="header-search">
                <label for="q" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Pretraga članaka</label>
                <input id="q" type="search" name="q" placeholder="Pretraži naslove i sadržaj…"
                       value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                <button type="submit" aria-label="Pretraži">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>
                    </svg>
                </button>
            </form>

            <?php if (Auth::isLoggedIn()): ?>
            <div class="user-nav">
                <?php
                    $parts = explode(' ', trim($_SESSION['user_name']));
                    $initials = mb_strtoupper(mb_substr($parts[0], 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : mb_substr($parts[0], 1, 1)));
                ?>
                <span class="user-avatar" aria-hidden="true"><?= $initials ?></span>
                <span class="user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <?php if (Auth::isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/admin" class="nav-link">Admin</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/odjava" class="nav-link" style="color:#5A5F6B">Odjava</a>
            </div>
            <?php else: ?>
            <nav class="header-nav">
                <a href="<?= BASE_URL ?>/prijava" class="nav-link">Prijava</a>
                <a href="<?= BASE_URL ?>/registracija" class="btn btn-accent">Registracija</a>
            </nav>
            <?php endif; ?>
        </div>

        <nav class="category-bar" aria-label="Kategorije">
            <?php
                $activeCat = $_GET['kategorija'] ?? null;
                $currentPath = '/' . trim(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen(parse_url(BASE_URL, PHP_URL_PATH))), '/');
            ?>
            <a href="<?= BASE_URL ?>/"
               class="<?= !$activeCat && $currentPath === '/' ? 'active' : '' ?>">Sve vesti</a>
            <?php foreach ($allCategories as $cat): ?>
            <a href="<?= BASE_URL ?>/?kategorija=<?= htmlspecialchars($cat['slug']) ?>"
               class="<?= $activeCat === $cat['slug'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['name']) ?>
            </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="container">
