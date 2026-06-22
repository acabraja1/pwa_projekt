<?php
require_once __DIR__ . '/includes/config.php';

$aktivna_stranica = 'kosarica';
$page_title = 'Košarica - GameZone';

if (!isset($_SESSION['kosarica']) || !is_array($_SESSION['kosarica'])) {
    $_SESSION['kosarica'] = []; // [proizvod_id => kolicina]
}

// ---- Obrada POST akcija (dodaj / azuriraj / ukloni / isprazni) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sigurnosna provjera nije uspjela. Pokušajte ponovno.');
        redirect('/kosarica.php');
    }

    $akcija = $_POST['akcija'] ?? '';

    if ($akcija === 'dodaj') {
        $proizvodId = filter_input(INPUT_POST, 'proizvod_id', FILTER_VALIDATE_INT);
        $kolicina = filter_input(INPUT_POST, 'kolicina', FILTER_VALIDATE_INT) ?: 1;
        $kolicina = max(1, min($kolicina, 20)); // razumna gornja granica

        if ($proizvodId) {
            // Provjeri da proizvod stvarno postoji i da ima zalihe (sigurnost: ne vjerujemo samo POST podacima)
            $stmt = $pdo->prepare('SELECT id, kolicina FROM proizvodi WHERE id = ?');
            $stmt->execute([$proizvodId]);
            $proizvod = $stmt->fetch();

            if ($proizvod) {
                $trenutna = $_SESSION['kosarica'][$proizvodId] ?? 0;
                $nova = min($trenutna + $kolicina, $proizvod['kolicina']);
                $_SESSION['kosarica'][$proizvodId] = $nova;
                flash_set('success', 'Proizvod je dodan u košaricu.');
            } else {
                flash_set('error', 'Odabrani proizvod ne postoji.');
            }
        }
    } elseif ($akcija === 'azuriraj') {
        $kolicine = $_POST['kolicina'] ?? [];
        if (is_array($kolicine)) {
            foreach ($kolicine as $pid => $kol) {
                $pid = (int)$pid;
                $kol = (int)$kol;
                if ($kol <= 0) {
                    unset($_SESSION['kosarica'][$pid]);
                } elseif (isset($_SESSION['kosarica'][$pid])) {
                    $_SESSION['kosarica'][$pid] = min($kol, 20);
                }
            }
        }
        flash_set('success', 'Košarica je ažurirana.');
    } elseif ($akcija === 'ukloni') {
        $proizvodId = filter_input(INPUT_POST, 'proizvod_id', FILTER_VALIDATE_INT);
        unset($_SESSION['kosarica'][$proizvodId]);
        flash_set('success', 'Proizvod je uklonjen iz košarice.');
    } elseif ($akcija === 'isprazni') {
        $_SESSION['kosarica'] = [];
        flash_set('success', 'Košarica je ispražnjena.');
    }

    redirect('/kosarica.php');
}

// ---- Dohvati podatke o proizvodima trenutno u košarici ----------------
$stavke = [];
$ukupno = 0;
if (!empty($_SESSION['kosarica'])) {
    $ids = array_map('intval', array_keys($_SESSION['kosarica']));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM proizvodi WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $proizvodiMap = [];
    foreach ($stmt->fetchAll() as $row) {
        $proizvodiMap[$row['id']] = $row;
    }

    foreach ($_SESSION['kosarica'] as $pid => $kol) {
        if (!isset($proizvodiMap[$pid])) {
            continue; // proizvod je u međuvremenu obrisan iz baze
        }
        $proizvod = $proizvodiMap[$pid];
        $redak = (float)$proizvod['cijena'] * $kol;
        $ukupno += $redak;
        $stavke[] = ['proizvod' => $proizvod, 'kolicina' => $kol, 'redak' => $redak];
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Vaša narudžba</span>
        <h2>Košarica</h2>
      </div>
    </div>

    <?php if (!$stavke): ?>
      <div class="empty-state">
        <h3>Košarica je prazna</h3>
        <p>Dodajte naslove iz kataloga kako biste nastavili.</p>
        <a href="/index.php" class="btn btn-primary">Pregledaj katalog</a>
      </div>
    <?php else: ?>
      <form action="/kosarica.php" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="akcija" value="azuriraj">
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Proizvod</th><th>Cijena</th><th>Količina</th><th>Ukupno</th><th></th></tr>
            </thead>
            <tbody>
              <?php foreach ($stavke as $s): $pr = $s['proizvod']; ?>
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                      <img src="/images/products/<?= e($pr['slika']) ?>" alt="" style="width:56px;height:35px;object-fit:cover;border:1px solid var(--border-soft);">
                      <a href="/proizvod.php?id=<?= (int)$pr['id'] ?>" style="font-weight:600;"><?= e($pr['naziv']) ?></a>
                    </div>
                  </td>
                  <td><?= format_cijena((float)$pr['cijena']) ?></td>
                  <td><input type="number" class="qty-input" name="kolicina[<?= (int)$pr['id'] ?>]" value="<?= (int)$s['kolicina'] ?>" min="0" max="<?= (int)$pr['kolicina'] ?>"></td>
                  <td><?= format_cijena($s['redak']) ?></td>
                  <td>
                    <button form="ukloni-<?= (int)$pr['id'] ?>" type="submit" class="btn btn-danger btn-sm">Ukloni</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;flex-wrap:wrap;gap:14px;">
          <button type="submit" class="btn btn-ghost">Ažuriraj količine</button>
          <div style="text-align:right;">
            <p style="margin-bottom:6px;">Ukupno za platiti</p>
            <span class="price-tag" style="font-size:24px;"><?= format_cijena($ukupno) ?></span>
          </div>
        </div>
      </form>

      <?php foreach ($stavke as $s): $pr = $s['proizvod']; ?>
        <form id="ukloni-<?= (int)$pr['id'] ?>" action="/kosarica.php" method="post" style="display:none;">
          <?= csrf_field() ?>
          <input type="hidden" name="akcija" value="ukloni">
          <input type="hidden" name="proizvod_id" value="<?= (int)$pr['id'] ?>">
        </form>
      <?php endforeach; ?>

      <div style="display:flex;justify-content:space-between;margin-top:30px;flex-wrap:wrap;gap:14px;">
        <form action="/kosarica.php" method="post" data-confirm="Isprazniti cijelu košaricu?">
          <?= csrf_field() ?>
          <input type="hidden" name="akcija" value="isprazni">
          <button type="submit" class="btn btn-ghost">Isprazni košaricu</button>
        </form>
        <a href="/narudzba.php" class="btn btn-primary">Nastavi na plaćanje</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
