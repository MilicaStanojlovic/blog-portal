<?php
// Kopiraj ovaj fajl u config.php i popuni svoje vrednosti.
// config.php NE IDE na GitHub (dodat u .gitignore).

define('DB_HOST', 'localhost');
define('DB_NAME', 'blog_portal');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Bazna putanja aplikacije (bez trailing slash)
define('BASE_URL', 'http://localhost/blog-portal/public');

// Maksimalna veličina upload-a slike (bajtovi): 2 MB
define('UPLOAD_MAX_SIZE', 2 * 1024 * 1024);
define('UPLOAD_ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
