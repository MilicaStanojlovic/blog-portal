<!DOCTYPE html>
<html lang="sr-Latn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> — Hronika Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box}
body{margin:0;font-family:Inter,system-ui,sans-serif;color:#16181D;background:#F7F6F3;min-height:100vh}
a{color:#16181D;text-decoration:none}
a:hover{color:#B8321A}
input,select,textarea,button{font:inherit}
input:focus,select:focus,textarea:focus{outline:2px solid #B8321A;outline-offset:1px}

.admin-wrap{display:flex;flex-wrap:wrap;min-height:100vh}

/* Sidebar nav */
.admin-nav{
  flex:1 1 240px;max-width:240px;
  background:#16181D;color:#E9E7E1;
  padding:24px 16px;
  display:flex;flex-direction:column;gap:4px;
  position:sticky;top:0;height:100vh;overflow-y:auto;
}
@media(max-width:700px){.admin-nav{max-width:100%;position:static;height:auto}}

.admin-nav__logo{
  font-family:'Source Serif 4',Georgia,serif;font-size:24px;font-weight:700;
  color:#fff;padding:0 12px 20px;display:block;line-height:1.2;
}
.admin-nav__logo span{color:#E8674F}
.admin-nav__logo small{
  display:block;font-family:Inter,sans-serif;font-size:11px;font-weight:600;
  letter-spacing:.08em;text-transform:uppercase;color:#A9ACB4;margin-top:2px;
}
.admin-nav a{
  display:flex;align-items:center;gap:12px;min-height:44px;
  padding:0 12px;border-radius:8px;
  color:#C9CBD1;font-size:15px;transition:background .15s,color .15s;
}
.admin-nav a:hover{background:#22262F;color:#fff}
.admin-nav a[aria-current="page"]{background:#2A2D35;color:#fff;font-weight:600}
.admin-nav a svg{flex-shrink:0}
.admin-nav__badge{
  margin-left:auto;font-size:12px;font-weight:700;
  padding:2px 8px;border-radius:999px;background:#B8321A;color:#fff;
}
.admin-nav__footer{
  margin-top:auto;padding:20px 12px 0;
  border-top:1px solid #2E3139;
  display:flex;flex-direction:column;gap:4px;font-size:14px;
}
.admin-nav__footer strong{color:#fff;font-size:14px}
.admin-nav__footer a{color:#A9ACB4;min-height:36px;font-size:14px}

/* Main area */
.admin-main{
  flex:999 1 560px;min-width:0;
  padding:32px;
  display:flex;flex-direction:column;gap:24px;
}

/* Page header row */
.admin-page-header{
  display:flex;flex-wrap:wrap;align-items:center;
  justify-content:space-between;gap:16px;
}
.admin-page-header h1{margin:0;font-size:28px;font-weight:700;letter-spacing:-.3px}
.admin-page-header p{margin:4px 0 0;font-size:15px;color:#5A5F6B}

/* Cards */
.card{background:#fff;border:1px solid #E4E2DC;border-radius:12px;padding:24px}
.card h2{margin:0 0 16px;font-size:18px;font-weight:700}

/* Stats row */
.stat-cards{display:flex;flex-wrap:wrap;gap:16px}
.stat-card{
  flex:1 1 180px;background:#fff;border:1px solid #E4E2DC;
  border-radius:12px;padding:20px;
  display:flex;flex-direction:column;gap:6px;
}
.stat-card__label{font-size:14px;color:#5A5F6B;font-weight:500}
.stat-card__value{font-size:36px;font-weight:700;letter-spacing:-.5px;line-height:1}
.stat-card__sub{font-size:13px;color:#5A5F6B}
.stat-card--alert .stat-card__value{color:#A12B16}
.stat-card--alert a{font-size:13px;color:#A12B16;font-weight:600}

/* Buttons */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:8px;
  height:44px;padding:0 18px;border-radius:8px;
  font-size:15px;font-weight:600;cursor:pointer;border:0;
  transition:opacity .15s;
}
.btn:hover{opacity:.88}
.btn-accent{background:#B8321A;color:#fff}
.btn-dark{background:#16181D;color:#fff}
.btn-outline{background:#fff;color:#16181D;border:1px solid #D6D3CB}
.btn-sm{height:36px;padding:0 12px;font-size:13px;font-weight:500}
.btn-danger{background:#fff;color:#A12B16;border:1px solid #F0C8BE}

/* Table */
.table-wrap{background:#fff;border:1px solid #E4E2DC;border-radius:12px;overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:680px}
th{font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;
   color:#5A5F6B;text-align:left;padding:12px 16px;border-bottom:1px solid #E4E2DC;white-space:nowrap}
td{padding:14px 16px;border-bottom:1px solid #EFEDE8;font-size:14px;vertical-align:middle}
tr:last-child td{border-bottom:0}

/* Status badges */
.badge{font-size:12px;font-weight:600;padding:4px 10px;border-radius:999px;white-space:nowrap}
.badge-green{background:#E3F0E6;color:#1E5B2E}
.badge-gray{background:#F1EFEA;color:#4A4F5A}
.badge-red{background:#FBE3DC;color:#8A2414}

/* Forms */
.form-row{display:flex;flex-direction:column;gap:6px}
.form-row label{font-size:14px;font-weight:600}
.form-row input[type=text],.form-row input[type=email],.form-row select,.form-row textarea{
  width:100%;padding:0 14px;border:1px solid #D6D3CB;border-radius:8px;
  font-size:15px;background:#fff;
}
.form-row input[type=text],.form-row input[type=email],.form-row select{height:44px}
.form-row textarea{padding:12px 14px;resize:vertical}
.form-hint{font-size:13px;color:#5A5F6B}

/* Flash messages */
.flash-success{
  display:flex;align-items:center;gap:10px;
  padding:14px 16px;border-radius:10px;
  background:#E3F0E6;color:#1E5B2E;font-size:14px;font-weight:500;
}
.flash-error{
  padding:14px 16px;border-radius:10px;
  background:#FBE3DC;color:#8A2414;font-size:14px;font-weight:500;
}

/* Pagination */
.pagination{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:14px 16px;font-size:14px;color:#5A5F6B}
.pagination-links{display:flex;gap:6px}
.pagination-links a,.pagination-links span{
  height:36px;padding:0 12px;display:flex;align-items:center;
  border:1px solid #E4E2DC;border-radius:8px;font-size:14px;
}
.pagination-links .current{background:#16181D;color:#fff;border-color:#16181D}
.pagination-links span:not(.current){color:#A9ACB4;cursor:default}
</style>
</head>
<body>
<div class="admin-wrap">

<nav class="admin-nav" aria-label="Admin meni">
  <a class="admin-nav__logo" href="<?= BASE_URL ?>/admin">
    Hronika<span>.</span><small>Admin</small>
  </a>

  <?php
  $section = $adminSection ?? '';
  $navItems = [
    ['href' => '/admin',         'section' => 'dashboard', 'label' => 'Pregled',          'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>'],
    ['href' => '/admin/clanci',  'section' => 'clanci',    'label' => 'Članci',            'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 4h11l3 3v13H5z"/><path d="M8 10h8M8 14h8M8 18h5"/></svg>'],
    ['href' => '/admin/komentari','section'=> 'komentari', 'label' => 'Komentari',         'icon' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>', 'badge' => $hiddenCommentsCount ?? 0],
  ];
  foreach ($navItems as $item):
  ?>
  <a href="<?= BASE_URL . $item['href'] ?>"
     <?= $section === $item['section'] ? 'aria-current="page"' : '' ?>>
    <?= $item['icon'] ?>
    <?= $item['label'] ?>
    <?php if (!empty($item['badge']) && $item['badge'] > 0): ?>
      <span class="admin-nav__badge"><?= (int)$item['badge'] ?></span>
    <?php endif; ?>
  </a>
  <?php endforeach; ?>

  <div class="admin-nav__footer">
    <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'admin') ?></strong>
    <a href="<?= BASE_URL ?>/">Nazad na portal</a>
    <a href="<?= BASE_URL ?>/odjava">Odjava</a>
  </div>
</nav>

<main class="admin-main">
<?php if (!empty($successMsg)): ?>
  <div class="flash-success">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>
    <?= htmlspecialchars($successMsg) ?>
  </div>
<?php endif; ?>
<?php if (!empty($errorMsg)): ?>
  <div class="flash-error"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>
