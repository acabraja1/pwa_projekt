<?php
/**
 * admin/obrisi-proizvod.php
 * Briše proizvod - samo POST, samo admin, s CSRF provjerom.
 * GET zahtjevi se odbijaju - ne smijemo brisati resurse GET-om.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/includes/admin_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    flash_set('error', 'Sigurnosna provjera nije uspjela.');
    redirect('/admin/proizvodi.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    flash_set('error', 'Neispravan zahtjev.');
    redirect('/admin/proizvodi.php');
}

// Dohvati sliku kako bismo je mogli obrisati s diska (samo upload, ne SVG iz /images/products/)
$stmt = $pdo->prepare('SELECT slika FROM proizvodi WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch();

if ($p) {
    $stmt = $pdo->prepare('DELETE FROM proizvodi WHERE id = ?');
    $stmt->execute([$id]);

    // Briši sliku s diska samo ako je iz uploads direktorija (nije iz defaultnog SVG seta)
    if ($p['slika'] && !str_ends_with($p['slika'], '.svg')) {
        $slika_path = __DIR__ . '/../uploads/proizvodi/' . $p['slika'];
        if (file_exists($slika_path)) {
            @unlink($slika_path);
        }
    }
    flash_set('success', 'Proizvod je obrisan.');
} else {
    flash_set('error', 'Proizvod nije pronađen.');
}

redirect('/admin/proizvodi.php');
