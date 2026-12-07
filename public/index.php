<?php
/**
 * Front controller — jedina ulazna tačka aplikacije.
 *
 * Tok zahteva:
 * 1. Apache .htaccess preusmeri sve zahteve ovde
 * 2. Ovde se inicijalizuje konekcija, sesija i router
 * 3. Router poziva odgovarajući blok koda (kontroler logika)
 * 4. Kontroler pripremi podatke i uključi template
 */

// --- Bootstrap ---
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/ArticleRepository.php';
require_once __DIR__ . '/../src/CommentRepository.php';
require_once __DIR__ . '/../src/CategoryRepository.php';
require_once __DIR__ . '/../src/UserRepository.php';
require_once __DIR__ . '/../src/TagRepository.php';

Auth::startSession();

$db          = Database::getInstance();
$articles    = new ArticleRepository($db);
$comments    = new CommentRepository($db);
$categories  = new CategoryRepository($db);
$users       = new UserRepository($db);
$tags        = new TagRepository($db);

// Dostupno u svim template-ima (za header category bar)
$allCategories = $categories->getAll();

// --- Router ---
// Uzimamo putanju bez base URL-a i query stringa
$requestUri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath    = parse_url(BASE_URL, PHP_URL_PATH); // npr. /blog-portal/public
$path        = '/' . trim(substr($requestUri, strlen($basePath)), '/');

$method = $_SERVER['REQUEST_METHOD'];

// Učitava sidebar podatke koji se koriste na listi i pretrazi
function sidebarData(PDO $db): array
{
    return [
        'categories' => $db->query(
            'SELECT c.id, c.name, c.slug, COUNT(a.id) AS article_count
             FROM   categories c
             LEFT JOIN articles a ON a.category_id = c.id AND a.status = "published"
             GROUP BY c.id ORDER BY c.name ASC'
        )->fetchAll(),
        'tags' => $db->query(
            'SELECT t.name, COUNT(at2.article_id) AS cnt
             FROM tags t
             JOIN article_tag at2 ON at2.tag_id = t.id
             GROUP BY t.id ORDER BY cnt DESC LIMIT 10'
        )->fetchAll(),
    ];
}

// Pomoćna funkcija za čist izlaz sa greškom
function abort(int $code, string $msg = ''): void {
    http_response_code($code);
    die(htmlspecialchars($msg ?: "HTTP $code"));
}

// =========================================================
// RUTE
// =========================================================

// GET / — početna stranica
if ($path === '/' && $method === 'GET') {
    $perPage       = 10;
    $currentPage   = max(1, (int)($_GET['stranica'] ?? 1));
    $activeCatSlug = $_GET['kategorija'] ?? null;
    $categoryId    = null;

    if ($activeCatSlug) {
        $cat = $categories->findBySlug($activeCatSlug);
        if (!$cat) abort(404, 'Kategorija nije pronađena.');
        $categoryId = $cat['id'];
        $pageTitle  = $cat['name'];
    }

    $articleList = $articles->getPublished($currentPage, $perPage, $categoryId);
    $totalPages  = (int)ceil($articles->countPublished($categoryId) / $perPage);
    $pageTitle   = $pageTitle ?? 'Najnovije';

    // Sidebar podaci
    $sidebar = sidebarData($db);
    $sidebarCategories = $sidebar['categories'];
    $popularTags       = $sidebar['tags'];

    // Za paginaciju link sa kategorijom
    $activeCatSlug = $activeCatSlug ? '&kategorija=' . urlencode($activeCatSlug) : '';

    require __DIR__ . '/../templates/list.php';
    exit;
}

// GET /clanak/{slug} — stranica članka
if (preg_match('#^/clanak/([a-z0-9\-]+)$#', $path, $m) && $method === 'GET') {
    $article = $articles->findBySlug($m[1]);
    if (!$article) abort(404, 'Članak nije pronađen.');

    $articles->incrementViews($article['id']);
    $commentList = $comments->getForArticle($article['id']);
    $pageTitle   = $article['title'];

    $articleTags = $db->prepare(
        'SELECT t.name FROM tags t
         JOIN article_tag at2 ON at2.tag_id = t.id
         WHERE at2.article_id = :id ORDER BY t.name'
    );
    $articleTags->execute([':id' => $article['id']]);
    $articleTags = $articleTags->fetchAll();

    require __DIR__ . '/../templates/article.php';
    exit;
}

// GET /pretraga — pretraga
if ($path === '/pretraga' && $method === 'GET') {
    $q           = trim($_GET['q'] ?? '');
    $currentPage = max(1, (int)($_GET['stranica'] ?? 1));
    $perPage     = 10;
    $articleList = $q ? $articles->search($q, $currentPage, $perPage) : [];
    $pageTitle   = $q ? 'Rezultati: ' . $q : 'Pretraga';
    $totalPages  = 1;
    $activeCatSlug = '';

    $sidebar = sidebarData($db);
    $sidebarCategories = $sidebar['categories'];
    $popularTags       = $sidebar['tags'];

    require __DIR__ . '/../templates/list.php';
    exit;
}

// GET /registracija — forma za registraciju
if ($path === '/registracija' && $method === 'GET') {
    if (Auth::isLoggedIn()) { header('Location: ' . BASE_URL . '/'); exit; }
    $pageTitle = 'Registracija';
    $errors = $old = [];
    require __DIR__ . '/../templates/register.php';
    exit;
}

// POST /registracija — obrada registracije
if ($path === '/registracija' && $method === 'POST') {
    if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');

    $old = [
        'name'  => trim($_POST['name']  ?? ''),
        'email' => trim($_POST['email'] ?? ''),
    ];
    $password        = $_POST['password']         ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    // Validacija
    $errors = [];
    if ($old['name'] === '')              $errors[] = 'Ime je obavezno.';
    if (strlen($old['name']) > 100)       $errors[] = 'Ime je predugačko (max 100 znakova).';
    if ($old['email'] === '')             $errors[] = 'E-mail adresa je obavezna.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail adresa nije ispravna.';
    if (strlen($password) < 8)            $errors[] = 'Lozinka mora imati najmanje 8 znakova.';
    if ($password !== $passwordConfirm)   $errors[] = 'Lozinke se ne podudaraju.';

    if (empty($errors) && $users->emailExists($old['email'])) {
        $errors[] = 'Korisnik sa ovom e-mail adresom već postoji.';
    }

    if (!empty($errors)) {
        $pageTitle = 'Registracija';
        require __DIR__ . '/../templates/register.php';
        exit;
    }

    $users->create($old['name'], $old['email'], $password);

    // Flash poruka za prijavu
    $_SESSION['flash_success'] = 'Registracija uspešna! Prijavite se.';
    header('Location: ' . BASE_URL . '/prijava');
    exit;
}

// GET /prijava — forma za prijavu
if ($path === '/prijava' && $method === 'GET') {
    if (Auth::isLoggedIn()) { header('Location: ' . BASE_URL . '/'); exit; }
    $pageTitle    = 'Prijava';
    $errors       = $old = [];
    $redirect     = $_GET['redirect'] ?? '';
    $flashSuccess = $_SESSION['flash_success'] ?? null;
    unset($_SESSION['flash_success']);
    require __DIR__ . '/../templates/login.php';
    exit;
}

// POST /prijava — obrada prijave
if ($path === '/prijava' && $method === 'POST') {
    if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');

    $old = ['email' => trim($_POST['email'] ?? '')];
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? '';

    $errors = [];
    if ($old['email'] === '')  $errors[] = 'E-mail adresa je obavezna.';
    if ($password === '')      $errors[] = 'Lozinka je obavezna.';

    if (empty($errors)) {
        $user = $users->findByEmail($old['email']);

        // Namerno ista poruka za pogrešan email i pogrešnu lozinku
        // (ne otkrivamo koje polje je pogrešno — zaštita od enumeracije korisnika)
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Pogrešna e-mail adresa ili lozinka.';
        }
    }

    if (!empty($errors)) {
        $pageTitle    = 'Prijava';
        $flashSuccess = null;
        require __DIR__ . '/../templates/login.php';
        exit;
    }

    Auth::login($user);

    // Preusmeri na traženu stranicu ili na početnu
    $destination = BASE_URL . '/';
    if ($redirect && str_starts_with($redirect, '/')) {
        $destination = BASE_URL . $redirect;
    }
    header('Location: ' . $destination);
    exit;
}

// GET /odjava
if ($path === '/odjava') {
    Auth::logout();
    header('Location: ' . BASE_URL . '/');
    exit;
}

// POST /komentar/dodaj
if ($path === '/komentar/dodaj' && $method === 'POST') {
    if (!Auth::isLoggedIn()) abort(401, 'Morate biti prijavljeni.');
    if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');

    $articleId = (int)($_POST['article_id'] ?? 0);
    $body      = trim($_POST['body'] ?? '');

    if ($articleId < 1 || $body === '') abort(400, 'Neispravan unos.');

    $comments->create($articleId, Auth::currentUserId(), $body);

    // Pronađi slug da bi preusmerili nazad na članak
    $stmt = $db->prepare('SELECT slug FROM articles WHERE id = :id');
    $stmt->execute([':id' => $articleId]);
    $slug = $stmt->fetchColumn();

    header('Location: ' . BASE_URL . '/clanak/' . rawurlencode($slug) . '#komentari');
    exit;
}

// POST /komentar/brisi
if ($path === '/komentar/brisi' && $method === 'POST') {
    if (!Auth::isLoggedIn()) abort(401, 'Morate biti prijavljeni.');
    if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');

    $commentId = (int)($_POST['comment_id'] ?? 0);
    $comments->deleteOwn($commentId, Auth::currentUserId());

    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_URL . '/'));
    exit;
}

// --- Admin rute ---
if (str_starts_with($path, '/admin')) {
    Auth::requireAdmin();

    // PRG flash poruke
    $successMsg = $_SESSION['admin_success'] ?? null;
    $errorMsg   = $_SESSION['admin_error']   ?? null;
    unset($_SESSION['admin_success'], $_SESSION['admin_error']);

    // Broj skrivenih komentara za nav badge
    $hiddenCommentsCount = $comments->countAdmin('hidden');

    // ── Dashboard ──────────────────────────────────────────────
    if ($path === '/admin' && $method === 'GET') {
        $stats = [
            'total'           => $db->query('SELECT COUNT(*) FROM articles')->fetchColumn(),
            'published'       => $db->query('SELECT COUNT(*) FROM articles WHERE status="published"')->fetchColumn(),
            'drafts'          => $db->query('SELECT COUNT(*) FROM articles WHERE status="draft"')->fetchColumn(),
            'comments'        => $db->query('SELECT COUNT(*) FROM comments')->fetchColumn(),
            'hidden_comments' => $hiddenCommentsCount,
            'comments_week'   => $db->query('SELECT COUNT(*) FROM comments WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)')->fetchColumn(),
            'users'           => $db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
        ];
        $topArticles   = $db->query('SELECT title, slug, views FROM articles WHERE status="published" ORDER BY views DESC LIMIT 5')->fetchAll();
        $recentComments = $db->query(
            'SELECT c.body, c.created_at, u.name AS author_name, a.title AS article_title, a.slug AS article_slug
             FROM comments c JOIN users u ON u.id=c.user_id JOIN articles a ON a.id=c.article_id
             ORDER BY c.created_at DESC LIMIT 5'
        )->fetchAll();
        $adminSection = 'dashboard';
        $pageTitle    = 'Pregled';
        require __DIR__ . '/../templates/admin/dashboard.php';
        exit;
    }

    // ── Lista članaka ──────────────────────────────────────────
    if ($path === '/admin/clanci' && $method === 'GET') {
        $perPage      = 20;
        $currentPage  = max(1, (int)($_GET['stranica'] ?? 1));
        $statusFilter = $_GET['status'] ?? '';
        $catFilter    = (int)($_GET['kategorija'] ?? 0);
        $q            = trim($_GET['q'] ?? '');

        // Ako ima pretragu, filtrirajmo po naslovu
        if ($q !== '') {
            $likeQ = '%' . $q . '%';
            $countStmt = $db->prepare('SELECT COUNT(*) FROM articles WHERE title LIKE :q' .
                ($statusFilter ? ' AND status=:s' : '') .
                ($catFilter ? ' AND category_id=:c' : ''));
            $countStmt->bindValue(':q', $likeQ);
            if ($statusFilter) $countStmt->bindValue(':s', $statusFilter);
            if ($catFilter)    $countStmt->bindValue(':c', $catFilter, PDO::PARAM_INT);
            $countStmt->execute();
            $totalCount = (int)$countStmt->fetchColumn();

            $listSql = 'SELECT a.id, a.title, a.slug, a.status, a.views, a.created_at,
                               c.name AS category_name, u.name AS author_name
                        FROM articles a JOIN categories c ON c.id=a.category_id JOIN users u ON u.id=a.author_id
                        WHERE a.title LIKE :q' .
                ($statusFilter ? ' AND a.status=:s' : '') .
                ($catFilter ? ' AND a.category_id=:c' : '') .
                ' ORDER BY a.created_at DESC LIMIT :limit OFFSET :offset';
            $listStmt = $db->prepare($listSql);
            $listStmt->bindValue(':q', $likeQ);
            if ($statusFilter) $listStmt->bindValue(':s', $statusFilter);
            if ($catFilter)    $listStmt->bindValue(':c', $catFilter, PDO::PARAM_INT);
            $listStmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
            $listStmt->bindValue(':offset', ($currentPage-1)*$perPage, PDO::PARAM_INT);
            $listStmt->execute();
            $articleList = $listStmt->fetchAll();
        } else {
            $totalCount  = $articles->countAllAdmin($statusFilter, $catFilter);
            $articleList = $articles->getAllAdmin($currentPage, $perPage, $statusFilter, $catFilter);
        }

        $totalPages  = max(1, (int)ceil($totalCount / $perPage));
        $statsArticles = [
            'total'  => $db->query('SELECT COUNT(*) FROM articles')->fetchColumn(),
            'drafts' => $db->query('SELECT COUNT(*) FROM articles WHERE status="draft"')->fetchColumn(),
        ];

        // Kategorije + tagovi za dolnji deo stranice
        $adminCategories = $db->query(
            'SELECT c.id, c.name, c.slug, COUNT(a.id) AS article_count
             FROM categories c LEFT JOIN articles a ON a.category_id=c.id
             GROUP BY c.id ORDER BY c.name ASC'
        )->fetchAll();
        $allTags = $tags->getAll();

        $adminSection = 'clanci';
        $pageTitle    = 'Članci';
        require __DIR__ . '/../templates/admin/clanci.php';
        exit;
    }

    // ── Novi članak — forma ────────────────────────────────────
    if ($path === '/admin/clanci/novo' && $method === 'GET') {
        $isNew       = true;
        $article     = [];
        $articleTags = [];
        $errors      = [];
        $old         = [];
        $adminSection = 'clanci';
        $pageTitle    = 'Novi članak';
        require __DIR__ . '/../templates/admin/clanak-uredi.php';
        exit;
    }

    // ── Novi članak — sačuvaj ──────────────────────────────────
    if ($path === '/admin/clanci/novo' && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');

        $old = [
            'title'       => trim($_POST['title']       ?? ''),
            'slug'        => trim($_POST['slug']         ?? ''),
            'excerpt'     => trim($_POST['excerpt']      ?? ''),
            'body'        => trim($_POST['body']         ?? ''),
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'status'      => in_array($_POST['save_status'] ?? '', ['published','draft']) ? $_POST['save_status'] : 'draft',
            'tags'        => trim($_POST['tags']          ?? ''),
            'image'       => '',
        ];

        $errors = [];
        if ($old['title']       === '') $errors[] = 'Naslov je obavezan.';
        if ($old['slug']        === '') $errors[] = 'Slug je obavezan.';
        if ($old['body']        === '') $errors[] = 'Sadržaj je obavezan.';
        if ($old['category_id'] === 0)  $errors[] = 'Izaberite kategoriju.';
        if ($old['slug'] !== '' && !preg_match('/^[a-z0-9\-]+$/', $old['slug']))
            $errors[] = 'Slug sme sadržati samo mala slova, brojeve i crtice.';

        if (empty($errors)) {
            $baseSlug = $old['slug'];
            $old['slug'] = uniqueSlug($db, 'articles', 'slug', $baseSlug);
        }

        // Upload slike
        $imageName = '';
        if (empty($errors) && !empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
                $errors[] = 'Dozvoljeni formati: JPG, PNG, WebP.';
            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                $errors[] = 'Slika mora biti manja od 2 MB.';
            } else {
                $uploadDir = __DIR__ . '/uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $imageName = uniqid('img_') . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
            }
        }
        $old['image'] = $imageName;

        if (!empty($errors)) {
            $isNew       = true;
            $article     = [];
            $articleTags = [];
            $adminSection = 'clanci';
            $pageTitle    = 'Novi članak';
            require __DIR__ . '/../templates/admin/clanak-uredi.php';
            exit;
        }

        $newId = $articles->create([
            'category_id' => $old['category_id'],
            'author_id'   => Auth::currentUserId(),
            'title'       => $old['title'],
            'slug'        => $old['slug'],
            'excerpt'     => $old['excerpt'],
            'body'        => $old['body'],
            'image'       => $old['image'],
            'status'      => $old['status'],
        ]);

        // Tagovi
        $tagNames = array_filter(array_map('trim', explode(',', $old['tags'])));
        $tagIds   = array_map(fn($n) => $tags->findOrCreate($n), $tagNames);
        $articles->setTags($newId, $tagIds);

        $_SESSION['admin_success'] = 'Članak je sačuvan.';
        header('Location: ' . BASE_URL . '/admin/clanci/uredi/' . $newId);
        exit;
    }

    // ── Uredi članak — forma ───────────────────────────────────
    if (preg_match('#^/admin/clanci/uredi/(\d+)$#', $path, $m) && $method === 'GET') {
        $article = $articles->findById((int)$m[1]);
        if (!$article) abort(404, 'Članak nije pronađen.');
        $isNew       = false;
        $articleTags = $tags->getByArticle($article['id']);
        $errors      = [];
        $old         = [];
        $adminSection = 'clanci';
        $pageTitle    = 'Uredi: ' . $article['title'];
        require __DIR__ . '/../templates/admin/clanak-uredi.php';
        exit;
    }

    // ── Uredi članak — sačuvaj ─────────────────────────────────
    if (preg_match('#^/admin/clanci/uredi/(\d+)$#', $path, $m) && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');
        $articleId = (int)$m[1];
        $article   = $articles->findById($articleId);
        if (!$article) abort(404, 'Članak nije pronađen.');

        $old = [
            'title'       => trim($_POST['title']       ?? ''),
            'slug'        => trim($_POST['slug']         ?? ''),
            'excerpt'     => trim($_POST['excerpt']      ?? ''),
            'body'        => trim($_POST['body']         ?? ''),
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'status'      => in_array($_POST['save_status'] ?? '', ['published','draft']) ? $_POST['save_status'] : ($article['status']),
            'tags'        => trim($_POST['tags']          ?? ''),
            'image'       => $article['image'] ?? '',
        ];

        $errors = [];
        if ($old['title']       === '') $errors[] = 'Naslov je obavezan.';
        if ($old['slug']        === '') $errors[] = 'Slug je obavezan.';
        if ($old['body']        === '') $errors[] = 'Sadržaj je obavezan.';
        if ($old['category_id'] === 0)  $errors[] = 'Izaberite kategoriju.';
        if ($old['slug'] !== '' && !preg_match('/^[a-z0-9\-]+$/', $old['slug']))
            $errors[] = 'Slug sme sadržati samo mala slova, brojeve i crtice.';

        // Provjera jedinstvenosti sluga
        if (empty($errors)) {
            $old['slug'] = uniqueSlug($db, 'articles', 'slug', $old['slug'], $articleId);
        }

        // Ukloni sliku
        if (!empty($_POST['remove_image'])) {
            $old['image'] = '';
        }

        // Upload nove slike
        if (empty($errors) && !empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
                $errors[] = 'Dozvoljeni formati: JPG, PNG, WebP.';
            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                $errors[] = 'Slika mora biti manja od 2 MB.';
            } else {
                $uploadDir = __DIR__ . '/uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $imageName = uniqid('img_') . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
                $old['image'] = $imageName;
            }
        }

        if (!empty($errors)) {
            $isNew       = false;
            $articleTags = $tags->getByArticle($articleId);
            $adminSection = 'clanci';
            $pageTitle    = 'Uredi: ' . $article['title'];
            require __DIR__ . '/../templates/admin/clanak-uredi.php';
            exit;
        }

        $articles->update($articleId, [
            'category_id' => $old['category_id'],
            'title'       => $old['title'],
            'slug'        => $old['slug'],
            'excerpt'     => $old['excerpt'],
            'body'        => $old['body'],
            'image'       => $old['image'],
            'status'      => $old['status'],
        ]);

        $tagNames = array_filter(array_map('trim', explode(',', $old['tags'])));
        $tagIds   = array_map(fn($n) => $tags->findOrCreate($n), $tagNames);
        $articles->setTags($articleId, $tagIds);

        $_SESSION['admin_success'] = 'Izmene su sačuvane.';
        header('Location: ' . BASE_URL . '/admin/clanci/uredi/' . $articleId);
        exit;
    }

    // ── Briši članak ───────────────────────────────────────────
    if (preg_match('#^/admin/clanci/brisi/(\d+)$#', $path, $m) && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');
        $articles->delete((int)$m[1]);
        $_SESSION['admin_success'] = 'Članak je obrisan.';
        header('Location: ' . BASE_URL . '/admin/clanci');
        exit;
    }

    // ── Komentari ──────────────────────────────────────────────
    if ($path === '/admin/komentari' && $method === 'GET') {
        $perPage     = 20;
        $currentPage = max(1, (int)($_GET['stranica'] ?? 1));
        $filter      = in_array($_GET['filter'] ?? '', ['','visible','hidden']) ? ($_GET['filter'] ?? '') : '';
        $totalCount  = $comments->countAdmin($filter);
        $totalPages  = max(1, (int)ceil($totalCount / $perPage));
        $commentList = $comments->getAllAdmin($currentPage, $perPage, $filter);
        $tabCounts   = [
            ''        => $comments->countAdmin(''),
            'visible' => $comments->countAdmin('visible'),
            'hidden'  => $hiddenCommentsCount,
        ];
        $adminSection = 'komentari';
        $pageTitle    = 'Moderacija komentara';
        require __DIR__ . '/../templates/admin/komentari.php';
        exit;
    }

    if (preg_match('#^/admin/komentari/(sakrij|prikazi|brisi)/(\d+)$#', $path, $m) && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');
        $cid = (int)$m[2];
        match($m[1]) {
            'sakrij' => $comments->hide($cid),
            'prikazi'=> $comments->unhide($cid),
            'brisi'  => $comments->delete($cid),
        };
        $back = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/admin/komentari');
        header('Location: ' . $back);
        exit;
    }

    // ── Kategorije ─────────────────────────────────────────────
    if ($path === '/admin/kategorije/novo' && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');
        $name = trim($_POST['name'] ?? '');
        if ($name !== '') {
            $slug = uniqueSlug($db, 'categories', 'slug', slugify($name));
            $categories->create($name, $slug);
            $_SESSION['admin_success'] = 'Kategorija je dodata.';
        }
        header('Location: ' . BASE_URL . '/admin/clanci#kategorije');
        exit;
    }

    if (preg_match('#^/admin/kategorije/preimenuj/(\d+)$#', $path, $m) && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');
        $name = trim($_POST['name'] ?? '');
        if ($name !== '') {
            $slug = uniqueSlug($db, 'categories', 'slug', slugify($name), (int)$m[1]);
            $categories->update((int)$m[1], $name, $slug);
            $_SESSION['admin_success'] = 'Kategorija je preimenovana.';
        }
        header('Location: ' . BASE_URL . '/admin/clanci#kategorije');
        exit;
    }

    if (preg_match('#^/admin/kategorije/brisi/(\d+)$#', $path, $m) && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');
        $catId = (int)$m[1];
        $stmt  = $db->prepare('SELECT COUNT(*) FROM articles WHERE category_id=:id');
        $stmt->execute([':id' => $catId]);
        if ((int)$stmt->fetchColumn() > 0) {
            $_SESSION['admin_error'] = 'Nije moguće obrisati kategoriju koja ima članke.';
        } else {
            $categories->delete($catId);
            $_SESSION['admin_success'] = 'Kategorija je obrisana.';
        }
        header('Location: ' . BASE_URL . '/admin/clanci#kategorije');
        exit;
    }

    // ── Tagovi ─────────────────────────────────────────────────
    if ($path === '/admin/tagovi/novo' && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');
        $name = trim($_POST['name'] ?? '');
        if ($name !== '') {
            $tags->create($name);
            $_SESSION['admin_success'] = 'Tag je dodat.';
        }
        header('Location: ' . BASE_URL . '/admin/clanci#kategorije');
        exit;
    }

    if (preg_match('#^/admin/tagovi/brisi/(\d+)$#', $path, $m) && $method === 'POST') {
        if (!Auth::validateCsrfToken($_POST['csrf_token'] ?? '')) abort(403, 'Neispravan CSRF token.');
        $tags->delete((int)$m[1]);
        $_SESSION['admin_success'] = 'Tag je obrisan.';
        header('Location: ' . BASE_URL . '/admin/clanci#kategorije');
        exit;
    }

    abort(404, 'Admin stranica nije pronađena.');
}

// 404 za sve ostalo
abort(404, 'Stranica nije pronađena.');
