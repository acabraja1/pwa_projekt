<?php
/**
 * admin_header.php
 * Zajedničko zaglavlje admin sučelja. Očekuje da je config.php i admin_auth.php
 * već učitano te da je postavljena varijabla $admin_aktivna i $page_title.
 */
$page_title = ($page_title ?? 'Admin') . ' — GameZone Admin';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title>
<link rel="stylesheet" href="/css/style.css">
<style>
  .admin-wrap { display: grid; grid-template-columns: 220px 1fr; min-height: 100vh; }
  .admin-sidebar { background: var(--bg-elevated); border-right: 1px solid var(--border-soft); padding: 24px 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
  .admin-sidebar .logo { display: block; padding: 0 20px 20px; border-bottom: 1px solid var(--border-soft); margin-bottom: 12px; font-size: 18px; }
  .admin-nav a { display: block; padding: 10px 20px; font-size: 14px; color: var(--text-muted); transition: color .2s, background .2s; border-left: 3px solid transparent; }
  .admin-nav a:hover, .admin-nav a.active { color: var(--text-primary); background: rgba(139,107,255,.08); border-left-color: var(--accent); }
  .admin-nav .nav-section { font-family: var(--font-mono); font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: var(--text-muted); padding: 18px 20px 6px; opacity: .6; }
  .admin-content { padding: 36px 40px; }
  .admin-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
  .stat-card { background: var(--bg-elevated); border: 1px solid var(--border-soft); border-radius: var(--radius); padding: 22px 24px; }
  .stat-card .stat-num { font-size: 34px; font-weight: 700; font-family: var(--font-mono); color: var(--accent-lime); }
  .stat-card .stat-label { font-size: 13px; color: var(--text-muted); margin-top: 4px; }
  @media(max-width: 860px) { .admin-wrap { grid-template-columns: 1fr; } .admin-sidebar { display:none; } .admin-content { padding: 20px; } .admin-stats { grid-template-columns: 1fr 1fr; } }
</style>
</head>
<body>
<div class="admin-wrap">
  <aside class="admin-sidebar">
    <a href="/admin/index.php" class="logo"><span class="logo-chip"></span>Game<span class="accent">Zone</span></a>
    <nav class="admin-nav">
      <div class="nav-section">Pregled</div>
      <a href="/admin/index.php" class="<?= ($admin_aktivna ?? '') === 'dashboard' ? 'active' : '' ?>">📊 Nadzorna ploča</a>
      <div class="nav-section">Katalog</div>
      <a href="/admin/proizvodi.php" class="<?= ($admin_aktivna ?? '') === 'proizvodi' ? 'active' : '' ?>">🎮 Proizvodi</a>
      <a href="/admin/proizvod-forma.php" class="<?= ($admin_aktivna ?? '') === 'novi-proizvod' ? 'active' : '' ?>">➕ Novi proizvod</a>
      <div class="nav-section">Poslovanje</div>
      <a href="/admin/narudzbe.php" class="<?= ($admin_aktivna ?? '') === 'narudzbe' ? 'active' : '' ?>">📦 Narudžbe</a>
      <a href="/admin/poruke.php" class="<?= ($admin_aktivna ?? '') === 'poruke' ? 'active' : '' ?>">✉️ Poruke</a>
      <div class="nav-section">Račun</div>
      <a href="/moj-racun.php">👤 Moj račun</a>
      <a href="/odjava.php">🚪 Odjava</a>
    </nav>
  </aside>
  <div class="admin-content">
    <?php $flash = flash_render(); if ($flash): ?><div style="margin-bottom:24px;"><?= $flash ?></div><?php endif; ?>
