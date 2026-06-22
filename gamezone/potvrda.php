<?php
require_once __DIR__ . '/includes/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$narudzba = null;
$stavke = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM narudzbe WHERE id = ?');
    $stmt->execute([$id]);
    $narudzba = $stmt->fetch();

    if ($narudzba) {
        // Sigurnosna provjera ovlasti: stranicu smije vidjeti samo gost koji je
        // tu narudžbu upravo kreirao (poklapanje sa session ID-em), ili prijavljeni
        // korisnik kojem narudžba pripada. Bez ove provjere bilo bi moguće
        // pogađanjem broja u URL-u (?id=123) vidjeti tuđe osobne podatke - IDOR ranjivost.
        $vlasnikSesije = ($_SESSION['zadnja_narudzba_id'] ?? null) === $narudzba['id'];
        $vlasnikRacuna = is_logged_in() && (int)$narudzba['korisnik_id'] === (int)$_SESSION['user_id'];

        if (!$vlasnikSesije && !$vlasnikRacuna) {
            $narudzba = null; // tretiramo kao da narudžba ne postoji
        } else {
            $stmt = $pdo->prepare('SELECT * FROM narudzba_stavke WHERE narudzba_id = ?');
            $stmt->execute([$id]);
            $stavke = $stmt->fetchAll();
        }
    }
}

$page_title = 'Narudžba zaprimljena - GameZone';
require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <?php if (!$narudzba): ?>
      <div class="empty-state">
        <h3>Narudžba nije pronađena</h3>
        <a href="/index.php" class="btn btn-primary">Natrag na naslovnicu</a>
      </div>
    <?php else: ?>
      <div class="form-card wide" style="margin:0 auto;text-align:center;">
        <span class="eyebrow" style="justify-content:center;">Hvala vam</span>
        <h2>Narudžba #<?= (int)$narudzba['id'] ?> je zaprimljena</h2>
        <p>Potvrda je poslana na <strong><?= e($narudzba['email']) ?></strong>. Status narudžbe možete pratiti u svom računu.</p>

        <div class="table-wrap" style="text-align:left;margin-top:28px;">
          <table>
            <thead><tr><th>Proizvod</th><th>Količina</th><th>Cijena</th></tr></thead>
            <tbody>
              <?php foreach ($stavke as $s): ?>
                <tr>
                  <td><?= e($s['naziv_proizvoda']) ?></td>
                  <td><?= (int)$s['kolicina'] ?></td>
                  <td><?= format_cijena((float)$s['cijena'] * $s['kolicina']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div style="display:flex;justify-content:flex-end;margin-top:16px;">
          <span class="price-tag" style="font-size:22px;">Ukupno: <?= format_cijena((float)$narudzba['ukupno']) ?></span>
        </div>

        <a href="/index.php" class="btn btn-primary" style="margin-top:28px;">Nastavi kupnju</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
