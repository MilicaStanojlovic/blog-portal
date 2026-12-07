<!DOCTYPE html>
<html lang="sr-Latn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija — Hronika</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="auth-page">

<header class="auth-header">
    <a href="<?= BASE_URL ?>/" class="auth-logo">Hronika<span>.</span></a>
</header>

<main class="auth-main">
    <div class="auth-pitch">
        <h1>Čitajte, komentarišite, budite deo priče.</h1>
        <p>Nalog vam omogućava da ostavljate komentare na člancima i upravljate sopstvenim komentarima.</p>
    </div>

    <div class="auth-box">
        <h1>Registracija</h1>

        <?php if (!empty($errors)): ?>
            <ul class="form-errors">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/registracija" novalidate
              style="display:flex;flex-direction:column;gap:16px">
            <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">

            <div class="form-field">
                <label for="name">Ime i prezime</label>
                <input type="text" id="name" name="name" required maxlength="100"
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>">
            </div>

            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required maxlength="255"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                       placeholder="ime@primer.rs">
            </div>

            <div class="form-field">
                <label for="password">Lozinka</label>
                <input type="password" id="password" name="password" required minlength="8">
                <span class="form-hint">Najmanje 8 karaktera.</span>
            </div>

            <div class="form-field">
                <label for="password_confirm">Ponovite lozinku</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <button type="submit" class="btn btn-accent btn-full">Napravi nalog</button>
        </form>

        <p class="auth-switch">
            Već imate nalog?
            <a href="<?= BASE_URL ?>/prijava">Prijavite se</a>
            &nbsp;·&nbsp;
            <a href="<?= BASE_URL ?>/">← Nazad na portal</a>
        </p>
    </div>
</main>

</body>
</html>
