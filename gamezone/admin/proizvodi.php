<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/includes/admin_auth.php';

$admin_aktivna = 'proizvodi';
$page_title = 'Proizvodi';

$stmt = $pdo->query(
    'SELECT p.*, k.naziv AS kategorija_naziv
     FROM proizvodi p
     LEFT JOIN kategorije k ON k.id = p.kategorija_id
     ORDER BY p.id DESC'
);
$proizvodi = $stmt->fetchAll();

require_once __DIR__ . '/includes/admin_header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:14px;">
  <h1>Proizvodi</h1>
  <a href="/admin/proizvod-forma.php" class="btn btn-primary">+ Novi proizvod</a>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr><th>ID</th><th>Slika</th><th>Naziv</th><th>Kategorija</th><th>Cijena</th><th>Zaliha</th><th>Akcije</th></tr>
    </thead>
    <tbody>
      <?php foreach ($proizvodi as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><img src="/images/products/<?= e($p['slika']) ?>" alt="" style="width:56px;height:36px;object-fit:cover;border:1px solid var(--border-soft);"></td>
          <td><a href="/proizvod.php?id=<?= (int)$p['id'] ?>" target="_blank" style="font-weight:600;"><?= e($p['naziv']) ?></a></td>
          <td><?= e($p['kategorija_naziv'] ?? '—') ?></td>
          <td><?= format_cijena((float)$p['cijena']) ?></td>
          <td><?= (int)$p['kolicina'] ?></td>
          <td>
            <div style="display:flex;gap:8px;">
              <a href="/admin/proizvod-forma.php?id=<?= (int)$p['id'] ?>" class="btn btn-ghost btn-sm">Uredi</a>
              <form action="/admin/obrisi-proizvod.php" method="post" data-confirm="Sigurno obrišeš ovaj proizvod?">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Obriši</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$proizvodi): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">Nema proizvoda.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
