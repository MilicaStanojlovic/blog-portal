# Specifikacija: Portal vesti / blog sa komentarima (PHP + MySQL)

## Cilj
Mali web portal sa člancima, kategorijama, pretragom i komentarima, napravljen u čistom PHP-u (bez frameworka) na LAMP steku. Projekat služi kao portfolio za prijavu na praksu (PHP/LAMP, SQL, backend osnove, bezbednost, Git). Svaki deo koda mora da se razume i objasni na intervjuu.

## Tehnologije
- PHP 8.x (OOP gde ima smisla, bez frameworka), PDO za rad sa bazom
- MySQL (InnoDB, strani ključevi, indeksi)
- Apache (XAMPP lokalno ili Linux/WSL), HTML, CSS (bez teških biblioteka), malo JavaScript-a
- Git + GitHub, README sa screenshot-ovima

## Uloge
- **Posetilac:** čita članke, pretražuje, vidi komentare
- **Registrovani korisnik:** piše i briše svoje komentare
- **Admin:** upravlja člancima, kategorijama i komentarima (moderacija)

## Funkcionalnosti
**Javni deo**
1. Početna: lista članaka (naslov, kratak opis, kategorija, autor, datum) sa paginacijom
2. Filtriranje po kategoriji i tagu
3. Pretraga po naslovu i sadržaju
4. Stranica članka sa komentarima i brojem pregleda
5. Registracija i prijava korisnika

**Korisnik**
6. Dodavanje komentara na članak, brisanje svog komentara
7. Prijava/odjava, sesije

**Admin panel**
8. CRUD za članke (naslov, slug, sadržaj, kategorija, tagovi, slika, status draft/objavljen)
9. CRUD za kategorije i tagove
10. Moderacija komentara (brisanje, skrivanje)
11. Jednostavna statistika (broj članaka, komentara, najčitaniji članci)

## Model podataka (MySQL)
- `users` (id, name, email UNIQUE, password_hash, role ENUM('user','admin'), created_at)
- `categories` (id, name, slug UNIQUE)
- `articles` (id, author_id → users, category_id → categories, title, slug UNIQUE, excerpt, body, image, status, views, created_at, updated_at)
- `tags` (id, name UNIQUE)
- `article_tag` (article_id, tag_id) — veza više-prema-više
- `comments` (id, article_id → articles, user_id → users, body, is_hidden, created_at)
- Indeksi: `articles(slug)`, `articles(category_id, created_at)`, FULLTEXT na `articles(title, body)`, `comments(article_id, created_at)`
- Strani ključevi sa `ON DELETE` pravilima (komentari se brišu sa člankom)

## Bezbednost (obavezno, pominje se na intervjuu)
- PDO **prepared statements** za sve upite (zaštita od SQL injection)
- `htmlspecialchars` pri ispisu (zaštita od XSS)
- `password_hash()` / `password_verify()` za lozinke
- CSRF token u svim formama koje menjaju podatke
- `session_regenerate_id()` pri prijavi, provera uloge na svakoj admin stranici
- Validacija unosa na serveru, bezbedan upload slika (provera tipa i veličine)

## Struktura projekta
```
/public        index.php (front controller), css, js, uploads
/src           Database.php, Auth.php, ArticleRepository.php, CommentRepository.php, ...
/templates     header.php, footer.php, article.php, list.php, admin/...
/config        config.php (ne ide na GitHub, samo config.example.php)
/sql           schema.sql, seed.sql (primer podataka)
README.md
```
Jednostavan router u `index.php`, prečišćeni URL-ovi (`/clanak/moj-naslov`) preko `.htaccess` (Apache `mod_rewrite`).

## Optimizacija i baza (odgovara temama iz oglasa)
- Jedan spor upit (pretraga) izmeriti pomoću `EXPLAIN`, dodati indeks i opisati razliku u README-ju
- Izbeći N+1 upite pri listi članaka (JOIN umesto upita u petlji)
- Paginacija preko `LIMIT/OFFSET`

## Plan rada (3–6 sati)
1. Baza: `schema.sql`, `seed.sql`, PDO konekcija
2. Lista članaka, stranica članka, kategorije, paginacija
3. Registracija, prijava, sesije
4. Komentari
5. Admin CRUD (članci, kategorije, tagovi)
6. Pretraga + `EXPLAIN`/indeks
7. Bezbednosni pregled (CSRF, XSS, SQLi), README sa screenshot-ovima, GitHub

## Kriterijumi gotovosti
- Aplikacija radi lokalno prateći uputstvo iz README-ja (`schema.sql` + `seed.sql`)
- Nema SQL upita sa direktno ubačenim korisničkim unosom
- Admin stranice nisu dostupne bez admin uloge
- Kod je na GitHub-u sa smislenim commit porukama
- Mogu da objasnim: tok zahteva, prepared statements, sesije, JOIN, indeks

## Napomena za asistenta (AI alat)
Vodi me korak po korak, objašnjavaj šta svaki deo radi i zašto, i čekaj da potvrdim da razumem pre nego što nastaviš dalje. Ne generiši sve odjednom.
