<?php
/**
 * Database — singleton wrapper oko PDO konekcije.
 *
 * Zašto singleton? Jedna konekcija ka bazi tokom celog zahteva je dovoljna
 * i jeftinija od ponovnog otvaranja veze pri svakom pozivu.
 */
class Database
{
    private static ?PDO $instance = null;

    // Konstruktor je privatan — ne sme se instancirati spolja.
    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );

            // PDO opcije: bacaj izuzetke na greške, vraćaj asocijativne nizove
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false, // pravi prepared statements
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // U produkciji nikad ne prikazuj detalje greške korisniku
                error_log('DB konekcija neuspešna: ' . $e->getMessage());
                die('Greška pri konekciji na bazu. Pokušajte kasnije.');
            }
        }

        return self::$instance;
    }
}
