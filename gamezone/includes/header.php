<?php
/**
 * header.php
 * Zajedničko zaglavlje. Očekuje da je includes/config.php već učitan
 * i da je (opcionalno) postavljena varijabla $aktivna_stranica i $page_title.
 */
$kategorije_nav = dohvati_kategorije($pdo);
$page_title = $page_title ?? 'GameZone';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title>
<meta name="description" content="GameZone - online trgovina videoigrama. Akcija, avantura, sport, strategija i RPG naslovi uz brzu dostavu.">
<link rel="stylesheet" href="/gamezone/css/style.css">
</head>
<body>

<header class="site-header" id="siteHeader">
  <div class="nav-wrap">
    <a href="/index.php" class="logo">
      <span class="logo-chip"></span>
      Game<span class="accent">Zone</span>
    </a>

    <nav class="main-nav" id="mainNav">
      <a href="/index.php" class="<?= ($aktivna_stranica ?? '') === 'pocetna' ? 'active' : '' ?>">Početna</a>
      <?php foreach ($kategorije_nav as $kat): ?>
        <a href="/kategorija.php?id=<?= (int)$kat['id'] ?>" class="<?= (($aktivna_kategorija_id ?? null) == $kat['id']) ? 'active' : '' ?>"><?= e($kat['naziv']) ?></a>
      <?php endforeach; ?>
      <a href="/o-nama.php" class="<?= ($aktivna_stranica ?? '') === 'o-nama' ? 'active' : '' ?>">O nama</a>
      <a href="/kontakt.php" class="<?= ($aktivna_stranica ?? '') === 'kontakt' ? 'active' : '' ?>">Kontakt</a>
    </nav>

    <div class="nav-actions">
      <?php if (is_logged_in()): ?>
        <a href="/moj-racun.php" class="icon-btn" title="Moj račun" aria-label="Moj račun">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.5-7 8-7s8 3 8 7"/></svg>
        </a>
      <?php else: ?>
        <a href="/prijava.php" class="icon-btn" title="Prijava" aria-label="Prijava">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.5-7 8-7s8 3 8 7"/></svg>
        </a>
      <?php endif; ?>
      <a href="/kosarica.php" class="icon-btn" title="Košarica" aria-label="Košarica">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
        <?php $bc = broj_stavki_kosarice(); if ($bc > 0): ?>
          <span class="cart-count"><?= (int)$bc ?></span>
        <?php endif; ?>
      </a>
      <button class="menu-toggle" id="menuToggle" aria-label="Otvori izbornik">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
      </button>
    </div>
  </div>
</header>
<div class="energy-divider"></div>

<main>
<?php $flash = flash_render(); if ($flash): ?>
  <div class="container" style="padding-top:24px;"><?= $flash /* već escapeano u flash_set pozivima */ ?></div>
<?php endif; ?>
