<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/includes/admin_auth.php';

$admin_aktivna = 'dashboard';
$page_title = 'Nadzorna ploča';

$br_proizvoda = $pdo->query('SELECT COUNT(*) FROM proizvodi')->fetchColumn();
$br_narudzbi  = $pdo->query('SELECT COUNT(*) FROM narudzbe')->fetchColumn();
$br_poruka    = $pdo->query('SELECT COUNT(*) FROM poruke WHERE procitano = 0')->fetchColumn();
$ukupno_prihod = $pdo->query('SELECT COALESCE(SUM(ukupno),0) FROM narudzbe')->fetchColumn();

// Zadnjih 5 narudžbi
$zadnje_narudzbe = $pdo->query(
    'SELECT * FROM narudzbe ORDER BY datum DESC LIMIT 5'
)->fetchAll();

require_once __DIR__ . '/includes/admin_header.php';
?>

<h1 style="margin-bottom:8px;">Nadzorna ploča</h1>
<p style="color:var(--text-muted);margin-bottom:32px;">Dobrodošli, <?= e($_SESSION['user_name']) ?>!</p>

<div class="admin-stats">
  <div class="stat-card">
    <div class="stat-num"><?= (int)$br_proizvoda ?></div>
    <div class="stat-label">Proizvoda u katalogu</div>
  </div>
  <div class="stat-card">
    <div class="stat-num"><?= (int)$br_narudzbi ?></div>
    <div class="stat-label">Ukupno narudžbi</div>
  </div>
  <div class="stat-card">
    <div class="stat-num"><?= (int)$br_poruka ?></div>
    <div class="stat-label">Nepročitanih poruka</div>
  </div>
</div>

<div class="form-card wide" style="margin-bottom:32px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
    <h3 style="font-size:17px;margin:0;">Zadnjih 5 narudžbi</h3>
    <a href="/admin/narudzbe.php" class="btn btn-ghost btn-sm">Sve narudžbe</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Kupac</th><th>Datum</th><th>Ukupno</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($zadnje_narudzbe as $n): ?>
          <tr>
            <td><?= (int)$n['id'] ?></td>
            <td><?= e($n['ime'] . ' ' . $n['prezime']) ?></td>
            <td><?= e(date('d.m.Y. H:i', strtotime($n['datum']))) ?></td>
            <td><?= format_cijena((float)$n['ukupno']) ?></td>
            <td><?= e($n['status']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$zadnje_narudzbe): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">Još nema narudžbi.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div style="display:flex;gap:14px;flex-wrap:wrap;">
  <a href="/admin/proizvod-forma.php" class="btn btn-primary">+ Dodaj novi proizvod</a>
  <a href="/admin/poruke.php" class="btn btn-ghost">Pregledaj poruke (<?= (int)$br_poruka ?> novih)</a>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
