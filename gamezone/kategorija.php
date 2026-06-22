<?php
require_once __DIR__ . '/includes/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirect('/index.php');
}

$stmt = $pdo->prepare('SELECT * FROM kategorije WHERE id = ?');
$stmt->execute([$id]);
$kategorija = $stmt->fetch();

if (!$kategorija) {
    http_response_code(404);
    $page_title = 'Kategorija nije pronađena';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container section"><div class="empty-state"><h3>Kategorija nije pronađena</h3><p>Provjerite poveznicu ili se vratite na naslovnicu.</p><a href="/index.php" class="btn btn-primary">Natrag na naslovnicu</a></div></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$aktivna_kategorija_id = $kategorija['id'];
$page_title = $kategorija['naziv'] . ' - GameZone';

$stmt = $pdo->prepare(
    'SELECT p.*, k.naziv AS kategorija_naziv FROM proizvodi p
     JOIN kategorije k ON k.id = p.kategorija_id
     WHERE p.kategorija_id = ? ORDER BY p.created_at DESC'
);
$stmt->execute([$id]);
$proizvodi = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Kategorija</span>
        <h2><?= e($kategorija['naziv']) ?></h2>
        <p style="max-width:60ch;margin-top:8px;"><?= e($kategorija['opis']) ?></p>
      </div>
    </div>

    <div class="chip-row">
      <a href="/index.php" class="chip">Sve kategorije</a>
      <?php foreach (dohvati_kategorije($pdo) as $kat): ?>
        <a href="/kategorija.php?id=<?= (int)$kat['id'] ?>" class="chip <?= $kat['id'] == $id ? 'active' : '' ?>"><?= e($kat['naziv']) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if ($proizvodi): ?>
      <div class="grid-proizvodi">
        <?php foreach ($proizvodi as $p): ?>
          <?php include __DIR__ . '/includes/kartica-proizvoda.php'; ?>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>Trenutno nema proizvoda u ovoj kategoriji</h3>
        <p>Pogledajte ostatak kataloga na naslovnici.</p>
        <a href="/index.php" class="btn btn-primary">Natrag na naslovnicu</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
