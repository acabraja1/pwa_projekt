<?php
require_once __DIR__ . '/includes/config.php';
require_login();

$aktivna_stranica = 'moj-racun';
$page_title = 'Moj račun - GameZone';

// Dohvati prijavljenog korisnika
$stmt = $pdo->prepare('SELECT * FROM korisnici WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$korisnik = $stmt->fetch();

if (!$korisnik) {
    // Korisnik je u međuvremenu obrisan iz baze - odjavi ga.
    redirect('/odjava.php');
}

// Dohvati narudžbe vezane SAMO uz ovog korisnika (filtrirano po user_id iz sesije,
// nema mogućnosti da netko vidi tuđe narudžbe mijenjanjem parametra u URL-u).
$stmt = $pdo->prepare('SELECT * FROM narudzbe WHERE korisnik_id = ? ORDER BY datum DESC');
$stmt->execute([$korisnik['id']]);
$narudzbe = $stmt->fetchAll();

$status_oznake = [
    'zaprimljeno' => 'Zaprimljeno',
    'u obradi' => 'U obradi',
    'poslano' => 'Poslano',
    'dostavljeno' => 'Dostavljeno',
];

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Korisnički račun</span>
        <h2>Pozdrav, <?= e($korisnik['ime']) ?>!</h2>
      </div>
      <form action="/odjava.php" method="get" style="margin:0;">
        <a href="/odjava.php" class="btn btn-ghost">Odjava</a>
      </form>
    </div>

    <div class="form-card wide" style="margin-bottom:40px;">
      <h3 style="margin-bottom:16px;font-size:17px;">Podaci o računu</h3>
      <div class="form-grid-2">
        <div class="form-row" style="margin-bottom:0;">
          <label>Ime i prezime</label>
          <p style="margin:0;"><?= e($korisnik['ime'] . ' ' . $korisnik['prezime']) ?></p>
        </div>
        <div class="form-row" style="margin-bottom:0;">
          <label>E-mail</label>
          <p style="margin:0;"><?= e($korisnik['email']) ?></p>
        </div>
      </div>
    </div>

    <div class="section-head">
      <div>
        <h3 style="font-size:20px;">Moje narudžbe</h3>
      </div>
    </div>

    <?php if (!$narudzbe): ?>
      <div class="empty-state">
        <h3>Još nemate narudžbi</h3>
        <p>Vaše buduće narudžbe pojavit će se ovdje.</p>
        <a href="/index.php" class="btn btn-primary">Pregledaj katalog</a>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Broj narudžbe</th><th>Datum</th><th>Status</th><th>Ukupno</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($narudzbe as $n): ?>
              <tr>
                <td>#<?= (int)$n['id'] ?></td>
                <td><?= e(date('d.m.Y. H:i', strtotime($n['datum']))) ?></td>
                <td><?= e($status_oznake[$n['status']] ?? $n['status']) ?></td>
                <td><?= format_cijena((float)$n['ukupno']) ?></td>
                <td><a href="/potvrda.php?id=<?= (int)$n['id'] ?>" class="btn btn-ghost btn-sm">Detalji</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
