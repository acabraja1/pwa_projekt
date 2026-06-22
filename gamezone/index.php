<?php
require_once __DIR__ . '/includes/config.php';

$aktivna_stranica = 'pocetna';
$page_title = 'GameZone - online trgovina videoigrama';

// Istaknuti proizvodi (prikazani u hero traci kao kratki "izlog")
$istaknuti = $pdo->query(
    'SELECT p.*, k.naziv AS kategorija_naziv FROM proizvodi p
     JOIN kategorije k ON k.id = p.kategorija_id
     WHERE p.istaknuto = 1 ORDER BY p.created_at DESC LIMIT 3'
)->fetchAll();

$heroProizvod = $istaknuti[0] ?? null;

// Svi proizvodi za glavni katalog
$proizvodi = $pdo->query(
    'SELECT p.*, k.naziv AS kategorija_naziv FROM proizvodi p
     JOIN kategorije k ON k.id = p.kategorija_id
     ORDER BY p.created_at DESC'
)->fetchAll();

$ukupnoProizvoda = count($proizvodi);
$ukupnoKategorija = count(dohvati_kategorije($pdo));

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-grid">
    <div>
      <span class="eyebrow">Nova sezona izdanja</span>
      <h1>Igraj prvi.<br>Igraj <span class="hl">GameZone</span>.</h1>
      <p class="lead">Pažljivo odabrana kolekcija akcijskih, avanturističkih, sportskih, strateških i RPG naslova. Trenutna digitalna dostava, bez čekanja u redu.</p>
      <div class="hero-actions">
        <a href="#katalog" class="btn btn-primary">Pregledaj katalog</a>
        <?php if ($heroProizvod): ?>
          <a href="/proizvod.php?id=<?= (int)$heroProizvod['id'] ?>" class="btn btn-ghost">Pogledaj izdvojeno</a>
        <?php endif; ?>
      </div>
      <div class="hero-stats">
        <div><strong><?= $ukupnoProizvoda ?></strong><span>Naslova</span></div>
        <div><strong><?= $ukupnoKategorija ?></strong><span>Kategorija</span></div>
        <div><strong>24/7</strong><span>Digitalna dostava</span></div>
      </div>
    </div>
    <?php if ($heroProizvod): ?>
    <a href="/proizvod.php?id=<?= (int)$heroProizvod['id'] ?>" class="hero-art">
      <span class="hero-badge">Izdvojeno</span>
      <img src="/images/products/<?= e($heroProizvod['slika']) ?>" alt="Naslovnica igre <?= e($heroProizvod['naziv']) ?>">
    </a>
    <?php endif; ?>
  </div>
</section>

<section class="section section-tight">
  <div class="container">
    <div class="value-row">
      <div class="value-card">
        <div class="vc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.5L18.5 21 12 16.5 5.5 21l2-7.5L2 9h7z"/></svg></div>
        <h4>Provjereni naslovi</h4>
        <p>Svaki naslov u katalogu prošao je internu provjeru kvalitete prije objave.</p>
      </div>
      <div class="value-card">
        <div class="vc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h7l-1 8 10-12h-7z"/></svg></div>
        <h4>Trenutna dostava</h4>
        <p>Kod narudžbe odmah dobivate pristup preuzimanju, bez fizičke dostave.</p>
      </div>
      <div class="value-card">
        <div class="vc-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
        <h4>Sigurno plaćanje</h4>
        <p>Podaci o narudžbi šifrirano se prenose i nikad se ne dijele s trećim stranama.</p>
      </div>
    </div>
  </div>
</section>

<?php if ($istaknuti): ?>
<section class="section section-tight">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Izbor urednika</span>
        <h2>Istaknuti naslovi</h2>
      </div>
    </div>
    <div class="grid-proizvodi">
      <?php foreach ($istaknuti as $p): ?>
        <?php include __DIR__ . '/includes/kartica-proizvoda.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section" id="katalog">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Cijela ponuda</span>
        <h2>Svi proizvodi</h2>
      </div>
    </div>

    <div class="chip-row">
      <a href="/index.php" class="chip active">Sve kategorije</a>
      <?php foreach (dohvati_kategorije($pdo) as $kat): ?>
        <a href="/kategorija.php?id=<?= (int)$kat['id'] ?>" class="chip"><?= e($kat['naziv']) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="grid-proizvodi">
      <?php foreach ($proizvodi as $p): ?>
        <?php include __DIR__ . '/includes/kartica-proizvoda.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
