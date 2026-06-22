<?php
/**
 * config.php
 * Konekcija na bazu podataka + sigurnosne postavke sesije.
 * Ova datoteka se uključuje na vrhu svake stranice.
 */

// ---- Postavke baze podataka ------------------------------------------
// Za XAMPP najčešće: host=localhost, user=root, lozinka='' (prazno).
// Ovdje je namjerno kreiran poseban korisnik s ograničenim pravima
// (samo SELECT/INSERT/UPDATE/DELETE, ne i DROP/ALTER) - vidi README.md.
define('DB_HOST', 'localhost');
define('DB_NAME', 'gamezone');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---- Sigurne postavke sesije (MORAJU se postaviti PRIJE session_start) --
ini_set('session.use_strict_mode', 1);     // odbij nepoznate ID-eve sesije
ini_set('session.cookie_httponly', 1);     // JS ne može čitati cookie (štiti od XSS krađe sesije)
ini_set('session.cookie_samesite', 'Lax'); // dodatna CSRF zaštita na razini preglednika
if (!empty($_SERVER['HTTPS'])) {
    ini_set('session.cookie_secure', 1);   // cookie samo preko HTTPS-a, ako je dostupan
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Sigurnosna HTTP zaglavlja ---------------------------------------
header('X-Content-Type-Options: nosniff');   // sprječava MIME-sniffing napade
header('X-Frame-Options: SAMEORIGIN');       // sprječava clickjacking (ugrađivanje u <iframe>)
header('Referrer-Policy: strict-origin-when-cross-origin');

// ---- U produkciji ne prikazujemo greške korisnicima -------------------
// (za vrijeme razvoja/ocjenjivanja možete privremeno postaviti display_errors=1)
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// ---- PDO konekcija s pripremljenim izjavama (prevencija SQL Injectiona) -
try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // pravi prepared statementi na razini MySQL servera
    ]);
} catch (PDOException $e) {
    error_log('Greška spajanja na bazu: ' . $e->getMessage());
    http_response_code(500);
    die('Trenutno nije moguće učitati stranicu. Pokušajte ponovno kasnije.');
}

require_once __DIR__ . '/functions.php';
