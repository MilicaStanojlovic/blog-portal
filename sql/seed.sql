-- Primer podataka za testiranje
USE blog_portal;

-- Admin korisnik: lozinka je "admin123"
INSERT INTO users (name, email, password_hash, role) VALUES
('Admin', 'admin@example.com', '$2y$12$examplehashplaceholder111111111111111111111111111', 'admin'),
('Marko Petrovic', 'marko@example.com', '$2y$12$examplehashplaceholder222222222222222222222222222', 'user');

-- Napomena: pokrenuti generate_hash.php da dobijes pravi hash pre korišćenja

INSERT INTO categories (name, slug) VALUES
('Tehnologija', 'tehnologija'),
('Programiranje', 'programiranje'),
('Vesti', 'vesti');

INSERT INTO tags (name) VALUES ('PHP'), ('MySQL'), ('Web'), ('Backend'), ('Sigurnost');

INSERT INTO articles (author_id, category_id, title, slug, excerpt, body, status) VALUES
(1, 2, 'Uvod u PHP i OOP', 'uvod-u-php-i-oop',
 'Kratki pregled objektno-orijentisanog programiranja u PHP 8.',
 '<p>PHP 8 donosi mnogo poboljšanja u OOP pristupu. Klase, interfejsi i trait-ovi čine kod čitljivijim i lakšim za održavanje.</p>',
 'published'),
(1, 1, 'MySQL indeksi objašnjeni', 'mysql-indeksi-objasnjeni',
 'Kako indeksi ubrzavaju upite i kada ih koristiti.',
 '<p>FULLTEXT indeks omogućava brzu pretragu po tekstu, dok B-tree indeks ubrzava ORDER BY i WHERE klauzule.</p>',
 'published');

INSERT INTO article_tag (article_id, tag_id) VALUES
(1, 1), (1, 3), (1, 4),
(2, 2), (2, 5);

INSERT INTO comments (article_id, user_id, body) VALUES
(1, 2, 'Odličan članak, sve je jasno objašnjeno!'),
(2, 2, 'Konačno razumem zašto su indeksi bitni.');
