<?php
/**
 * admin_auth.php
 * Uključiti na početku svake admin stranice NAKON config.php.
 * Provjerava je li korisnik prijavljen I ima li ulogu "admin".
 * Ako ne, preusmjerava na stranicu za prijavu.
 */
if (!function_exists('is_admin')) {
    require_once __DIR__ . '/../../includes/config.php';
}

if (!is_admin()) {
    flash_set('error', 'Pristup zahtijeva administratorske ovlasti. Prijavite se kao administrator.');
    redirect('/prijava.php');
}
