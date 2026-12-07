# Blog Portal (PHP + MySQL)

Portfolio projekat — web portal sa člancima, kategorijama, pretragom i komentarima.

## Tehnologije
- PHP 8.x, PDO, OOP bez frameworka
- MySQL (InnoDB, strani ključevi, FULLTEXT indeks)
- Apache + mod_rewrite (XAMPP lokalno)

## Pokretanje lokalno

```bash
# 1. Kloniraj repozitorijum u XAMPP htdocs folder
#    npr. C:/xampp/htdocs/blog-portal

# 2. Kreiraj bazu
mysql -u root < sql/schema.sql
mysql -u root < sql/seed.sql

# 3. Kopiraj i popuni konfiguraciju
cp config/config.example.php config/config.php
# uredi config.php: DB_USER, DB_PASS, BASE_URL

# 4. Otvori http://localhost/blog-portal/public/
```

## Struktura projekta

```
public/         Front controller (index.php), CSS, JS, uploads
src/            PHP klase (Database, Auth, Repository-ji)
templates/      HTML šabloni (header, footer, article, list, admin/)
config/         config.example.php (config.php nije u gitu)
sql/            schema.sql — DDL, seed.sql — primer podataka
```

## Bezbednost
- Svi SQL upiti koriste **PDO prepared statements** (zaštita od SQL injection)
- Korisnički unos se ispisuje kroz `htmlspecialchars()` (zaštita od XSS)
- Lozinke se čuvaju kao `password_hash()` Bcrypt hash
- **CSRF tokeni** u svim POST formama
- `session_regenerate_id()` pri prijavi
- Admin stranice proveravaju ulogu pri svakom zahtevu

## Optimizacija baze

> TODO: izmeriti spor upit pomoću `EXPLAIN`, dodati indeks, opisati razliku

Primer `EXPLAIN` upita za pretragu:
```sql
EXPLAIN SELECT * FROM articles WHERE MATCH(title, body) AGAINST('php' IN BOOLEAN MODE);
```

## Funkcionalnosti

- Lista članaka sa paginacijom i filterom po kategoriji
- Pretraga (MySQL FULLTEXT)
- Stranica članka sa komentarima
- Registracija i prijava korisnika (Bcrypt, CSRF zaštita)
- **Admin panel** — CRUD za članke, kategorije i tagove
- Upload naslovne slike (JPG/PNG/WebP, max 2 MB)
- Moderacija komentara (sakrij / prikaži / obriši)
- Slug generacija sa srpskim transliteracijom

