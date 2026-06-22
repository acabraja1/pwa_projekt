<?php
require_once __DIR__ . '/includes/config.php';

$aktivna_stranica = 'narudzba';
$page_title = 'Dovršite narudžbu - GameZone';

// ---- Dohvati stavke košarice (isto kao u kosarica.php) -----------------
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
        if (!isset($proizvodiMap[$pid])) continue;
        $proizvod = $proizvodiMap[$pid];
        $redak = (float)$proizvod['cijena'] * $kol;
        $ukupno += $redak;
        $stavke[] = ['proizvod' => $proizvod, 'kolicina' => $kol, 'redak' => $redak];
    }
}

if (!$stavke) {
    flash_set('error', 'Vaša košarica je prazna - dodajte proizvode prije naručivanja.');
    redirect('/kosarica.php');
}

// ---- Predispuni podatke ako je korisnik prijavljen ---------------------
$podaci = [
    'ime' => $_SESSION['user_name'] ?? '',
    'prezime' => '',
    'email' => $_SESSION['user_email'] ?? '',
    'adresa' => '', 'grad' => '', 'postanski_broj' => '', 'telefon' => '',
];
$greske = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sigurnosna provjera nije uspjela. Pokušajte ponovno.');
        redirect('/narudzba.php');
    }

    foreach (array_keys($podaci) as $polje) {
        $podaci[$polje] = trim((string)($_POST[$polje] ?? ''));
    }

    // ---- Server-side validacija (nikad se ne oslanjati samo na HTML "required") ----
    if ($podaci['ime'] === '' || mb_strlen($podaci['ime']) > 60) {
        $greske['ime'] = 'Unesite ispravno ime.';
    }
    if ($podaci['prezime'] === '' || mb_strlen($podaci['prezime']) > 60) {
        $greske['prezime'] = 'Unesite ispravno prezime.';
    }
    if (!filter_var($podaci['email'], FILTER_VALIDATE_EMAIL)) {
        $greske['email'] = 'Unesite ispravnu e-mail adresu.';
    }
    if ($podaci['adresa'] === '' || mb_strlen($podaci['adresa']) > 160) {
        $greske['adresa'] = 'Unesite adresu dostave.';
    }
    if ($podaci['grad'] === '' || mb_strlen($podaci['grad']) > 80) {
        $greske['grad'] = 'Unesite grad.';
    }
    if (!preg_match('/^[0-9]{4,10}$/', $podaci['postanski_broj'])) {
        $greske['postanski_broj'] = 'Poštanski broj smije sadržavati samo znamenke.';
    }
    if (!preg_match('/^[0-9+\s\-\/]{6,20}$/', $podaci['telefon'])) {
        $greske['telefon'] = 'Unesite ispravan broj telefona.';
    }

    if (!$greske) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO narudzbe (korisnik_id, ime, prezime, email, adresa, grad, postanski_broj, telefon, ukupno, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "zaprimljeno")'
            );
            $stmt->execute([
                $_SESSION['user_id'] ?? null,
                $podaci['ime'], $podaci['prezime'], $podaci['email'],
                $podaci['adresa'], $podaci['grad'], $podaci['postanski_broj'], $podaci['telefon'],
                $ukupno,
            ]);
            $narudzbaId = (int)$pdo->lastInsertId();

            $stmtStavka = $pdo->prepare(
                'INSERT INTO narudzba_stavke (narudzba_id, proizvod_id, naziv_proizvoda, cijena, kolicina) VALUES (?, ?, ?, ?, ?)'
            );
            $stmtZaliha = $pdo->prepare('UPDATE proizvodi SET kolicina = GREATEST(kolicina - ?, 0) WHERE id = ?');

            foreach ($stavke as $s) {
                $stmtStavka->execute([
                    $narudzbaId, $s['proizvod']['id'], $s['proizvod']['naziv'],
                    $s['proizvod']['cijena'], $s['kolicina'],
                ]);
                $stmtZaliha->execute([$s['kolicina'], $s['proizvod']['id']]);
            }

            $pdo->commit();

            $_SESSION['kosarica'] = [];
            // Pamtimo ID zadnje narudžbe gosta u sesiji - potvrda.php koristi ovo
            // za provjeru ovlasti, kako netko ne bi mogao pogađanjem ID-a u URL-u
            // (IDOR - Insecure Direct Object Reference) vidjeti tuđu narudžbu.
            $_SESSION['zadnja_narudzba_id'] = $narudzbaId;
            redirect('/potvrda.php?id=' . $narudzbaId);
        } catch (Throwable $ex) {
            $pdo->rollBack();
            error_log('Greška pri spremanju narudžbe: ' . $ex->getMessage());
            flash_set('error', 'Došlo je do greške pri spremanju narudžbe. Pokušajte ponovno.');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Posljednji korak</span>
        <h2>Podaci za dostavu</h2>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:36px;align-items:start;" class="checkout-grid">
      <form action="/narudzba.php" method="post" class="form-card wide" novalidate>
        <?= csrf_field() ?>

        <div class="form-grid-2">
          <div class="form-row">
            <label for="ime">Ime</label>
            <input type="text" id="ime" name="ime" value="<?= e($podaci['ime']) ?>" class="<?= isset($greske['ime']) ? 'input-error' : '' ?>" required>
            <?php if (isset($greske['ime'])): ?><p class="error-text"><?= e($greske['ime']) ?></p><?php endif; ?>
          </div>
          <div class="form-row">
            <label for="prezime">Prezime</label>
            <input type="text" id="prezime" name="prezime" value="<?= e($podaci['prezime']) ?>" class="<?= isset($greske['prezime']) ? 'input-error' : '' ?>" required>
            <?php if (isset($greske['prezime'])): ?><p class="error-text"><?= e($greske['prezime']) ?></p><?php endif; ?>
          </div>
        </div>

        <div class="form-row">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" value="<?= e($podaci['email']) ?>" class="<?= isset($greske['email']) ? 'input-error' : '' ?>" required>
          <?php if (isset($greske['email'])): ?><p class="error-text"><?= e($greske['email']) ?></p><?php endif; ?>
        </div>

        <div class="form-row">
          <label for="adresa">Adresa</label>
          <input type="text" id="adresa" name="adresa" value="<?= e($podaci['adresa']) ?>" class="<?= isset($greske['adresa']) ? 'input-error' : '' ?>" required>
          <?php if (isset($greske['adresa'])): ?><p class="error-text"><?= e($greske['adresa']) ?></p><?php endif; ?>
        </div>

        <div class="form-grid-2">
          <div class="form-row">
            <label for="grad">Grad</label>
            <input type="text" id="grad" name="grad" value="<?= e($podaci['grad']) ?>" class="<?= isset($greske['grad']) ? 'input-error' : '' ?>" required>
            <?php if (isset($greske['grad'])): ?><p class="error-text"><?= e($greske['grad']) ?></p><?php endif; ?>
          </div>
          <div class="form-row">
            <label for="postanski_broj">Poštanski broj</label>
            <input type="text" id="postanski_broj" name="postanski_broj" value="<?= e($podaci['postanski_broj']) ?>" class="<?= isset($greske['postanski_broj']) ? 'input-error' : '' ?>" required>
            <?php if (isset($greske['postanski_broj'])): ?><p class="error-text"><?= e($greske['postanski_broj']) ?></p><?php endif; ?>
          </div>
        </div>

        <div class="form-row">
          <label for="telefon">Telefon</label>
          <input type="tel" id="telefon" name="telefon" value="<?= e($podaci['telefon']) ?>" class="<?= isset($greske['telefon']) ? 'input-error' : '' ?>" placeholder="npr. 091 234 5678" required>
          <?php if (isset($greske['telefon'])): ?><p class="error-text"><?= e($greske['telefon']) ?></p><?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Potvrdi narudžbu</button>
      </form>

      <div class="form-card" style="background:var(--bg-elevated);">
        <h4 style="margin-bottom:16px;">Sažetak narudžbe</h4>
        <?php foreach ($stavke as $s): ?>
          <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:10px;color:var(--text-muted);">
            <span><?= (int)$s['kolicina'] ?> &times; <?= e($s['proizvod']['naziv']) ?></span>
            <span><?= format_cijena($s['redak']) ?></span>
          </div>
        <?php endforeach; ?>
        <div style="border-top:1px solid var(--border-soft);margin-top:14px;padding-top:14px;display:flex;justify-content:space-between;">
          <strong>Ukupno</strong>
          <span class="price-tag"><?= format_cijena($ukupno) ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<style>@media (max-width:780px){.checkout-grid{grid-template-columns:1fr !important;}}</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
