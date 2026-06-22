<?php
/**
 * odjava.php
 * Odjava korisnika - uništava sesiju na siguran način.
 */
require_once __DIR__ . '/includes/config.php';

$_SESSION = [];

// Briše i kolačić sesije na klijentu (ne samo podatke na poslužitelju).
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

session_destroy();

session_start();
flash_set('success', 'Uspješno ste odjavljeni.');
redirect('/index.php');
