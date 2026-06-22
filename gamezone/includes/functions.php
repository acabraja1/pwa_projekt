<?php
/**
 * functions.php
 * Pomoćne funkcije koje se koriste kroz cijelu aplikaciju.
 * Posebna pažnja posvećena je sigurnosnim funkcijama (CSRF, escaping...).
 */

/**
 * e() - kratica za htmlspecialchars().
 * Koristi se SVAKI PUT kada se podatak iz baze ili od korisnika ispisuje
 * u HTML, kako bi se spriječio XSS (Cross-Site Scripting).
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generira (ili vraća postojeći) CSRF token vezan uz korisničku sesiju.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Ispisuje skriveno polje s CSRF tokenom - dodati u SVAKU formu (POST).
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Provjerava CSRF token poslan iz forme. hash_equals() štiti od timing napada.
 */
function csrf_verify(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Pomoćna funkcija za sigurno preusmjeravanje unutar aplikacije.
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Sprema poruku koja će se prikazati na sljedećoj stranici (flash poruka).
 */
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Ispisuje i briše sve flash poruke (uspjeh/greška) iz sesije.
 */
function flash_render(): string
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $html = '';
    foreach ($_SESSION['flash'] as $f) {
        $cls = $f['type'] === 'error' ? 'poruka-greska' : 'poruka-uspjeh';
        $html .= '<div class="flash ' . $cls . '">' . e($f['message']) . '</div>';
    }
    unset($_SESSION['flash']);
    return $html;
}

function format_cijena(float $cijena): string
{
    return number_format($cijena, 2, ',', '.') . ' €';
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['user_role'] ?? '') === 'admin';
}

/**
 * Zahtijeva prijavu - ako korisnik nije prijavljen, šalje ga na prijavu.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('error', 'Morate se prijaviti za pristup ovoj stranici.');
        redirect('/prijava.php');
    }
}

/**
 * Generira URL-friendly slug iz naziva (koristi se u admin formi za proizvode).
 */
function slugify(string $text): string
{
    $text = trim($text);
    $text = strtr($text, [
        'č' => 'c', 'ć' => 'c', 'đ' => 'd', 'š' => 's', 'ž' => 'z',
        'Č' => 'c', 'Ć' => 'c', 'Đ' => 'd', 'Š' => 's', 'Ž' => 'z',
    ]);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Dohvaća sve kategorije (koristi se u navigaciji i formama) - jedan upit, keširan po requestu.
 */
function dohvati_kategorije(PDO $pdo): array
{
    static $cache = null;
    if ($cache === null) {
        $stmt = $pdo->query('SELECT id, naziv, slug FROM kategorije ORDER BY naziv ASC');
        $cache = $stmt->fetchAll();
    }
    return $cache;
}

/**
 * Vraća broj artikala trenutno u košarici (session-based košarica).
 */
function broj_stavki_kosarice(): int
{
    if (empty($_SESSION['kosarica']) || !is_array($_SESSION['kosarica'])) {
        return 0;
    }
    return array_sum(array_column($_SESSION['kosarica'], 'kolicina'));
}
