<?php
require_once __DIR__ . '/includes/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirect('/index.php');
}

$stmt = $pdo->prepare(
    'SELECT p.*, k.naziv AS kategorija_naziv, k.id AS kategorija_id FROM proizvodi p
     JOIN kategorije k ON k.id = p.kategorija_id
     WHERE p.id = ?'
);
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    http_response_code(404);
    $page_title = 'Proizvod nije pronađen';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container section"><div class="empty-state"><h3>Proizvod nije pronađen</h3><p>Možda je uklonjen iz ponude.</p><a href="/index.php" class="btn btn-primary">Natrag na naslovnicu</a></div></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$aktivna_kategorija_id = $p['kategorija_id'];
$page_title = $p['naziv'] . ' - GameZone';

// Slični proizvodi iz iste kategorije
$stmt = $pdo->prepare(
    'SELECT p.*, k.naziv AS kategorija_naziv FROM proizvodi p
     JOIN kategorije k ON k.id = p.kategorija_id
     WHERE p.kategorija_id = ? AND p.id != ? ORDER BY RAND() LIMIT 3'
);
$stmt->execute([$p['kategorija_id'], $p['id']]);
$slicni = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="product-detail">
      <div class="gallery">
        <img src="/images/products/<?= e($p['slika']) ?>" alt="Naslovnica igre <?= e($p['naziv']) ?>">
      </div>
      <div>
        <span class="badge-kategorija"><a href="/kategorija.php?id=<?= (int)$p['kategorija_id'] ?>"><?= e($p['kategorija_naziv']) ?></a></span>
        <h1><?= e($p['naziv']) ?></h1>

        <div class="product-meta">
          <span>Izdavač: <strong><?= e($p['izdavac']) ?></strong></span>
          <span>Datum izlaska: <strong><?= e(date('d.m.Y.', strtotime($p['datum_izlaska']))) ?></strong></span>
          <span>Dostupno: <strong><?= $p['kolicina'] > 0 ? (int)$p['kolicina'] . ' kom' : 'Nema na skladištu' ?></strong></span>
        </div>

        <p><?= nl2br(e($p['opis_dugi'])) ?></p>

        <div class="price-block">
          <span class="price-tag"><?= format_cijena((float)$p['cijena']) ?></span>
        </div>

        <?php if ($p['kolicina'] > 0): ?>
        <form action="/kosarica.php" method="post" style="max-width:280px;">
          <?= csrf_field() ?>
          <input type="hidden" name="akcija" value="dodaj">
          <input type="hidden" name="proizvod_id" value="<?= (int)$p['id'] ?>">
          <div class="form-row">
            <label for="kolicina">Količina</label>
            <input type="number" id="kolicina" name="kolicina" value="1" min="1" max="<?= (int)$p['kolicina'] ?>">
          </div>
          <button type="submit" class="btn btn-primary btn-block">Dodaj u košaricu</button>
        </form>
        <?php else: ?>
          <button class="btn btn-ghost" disabled>Trenutno nedostupno</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php if ($slicni): ?>
<section class="section section-tight">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Možda vas zanima</span>
        <h2>Slični naslovi</h2>
      </div>
    </div>
    <div class="grid-proizvodi">
      <?php foreach ($slicni as $p): ?>
        <?php include __DIR__ . '/includes/kartica-proizvoda.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
