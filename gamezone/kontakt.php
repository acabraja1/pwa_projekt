<?php
require_once __DIR__ . '/includes/config.php';

$aktivna_stranica = 'kontakt';
$page_title = 'Kontakt - GameZone';

$podaci = ['ime' => '', 'email' => '', 'naslov' => '', 'poruka' => ''];
$greske = [];
$poslano = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $greske['opce'] = 'Sigurnosna provjera nije uspjela. Pokušajte ponovno.';
    } elseif (!empty($_POST['web'])) {
        // Honeypot polje ispunjeno - tihо odbijamo (vjerojatno bot).
        $greske['opce'] = 'Slanje poruke trenutno nije moguće.';
    } else {
        $podaci['ime'] = trim((string)($_POST['ime'] ?? ''));
        $podaci['email'] = trim((string)($_POST['email'] ?? ''));
        $podaci['naslov'] = trim((string)($_POST['naslov'] ?? ''));
        $podaci['poruka'] = trim((string)($_POST['poruka'] ?? ''));

        if ($podaci['ime'] === '' || mb_strlen($podaci['ime']) > 80) {
            $greske['ime'] = 'Unesite ispravno ime.';
        }
        if (!filter_var($podaci['email'], FILTER_VALIDATE_EMAIL)) {
            $greske['email'] = 'Unesite ispravnu e-mail adresu.';
        }
        if ($podaci['naslov'] === '' || mb_strlen($podaci['naslov']) > 120) {
            $greske['naslov'] = 'Unesite naslov poruke (najviše 120 znakova).';
        }
        if ($podaci['poruka'] === '' || mb_strlen($podaci['poruka']) > 2000) {
            $greske['poruka'] = 'Unesite poruku (najviše 2000 znakova).';
        }

        if (!$greske) {
            $stmt = $pdo->prepare(
                'INSERT INTO poruke (ime, email, naslov, poruka) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$podaci['ime'], $podaci['email'], $podaci['naslov'], $podaci['poruka']]);

            flash_set('success', 'Hvala! Vaša poruka je zaprimljena, odgovorit ćemo vam što prije.');
            redirect('/kontakt.php');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Tu smo za vas</span>
        <h2>Kontaktirajte nas</h2>
      </div>
    </div>

    <div class="hero-grid" style="padding:0;gap:48px;align-items:start;">
      <div class="form-card wide" style="margin:0;">
        <?php if (isset($greske['opce'])): ?><div class="flash poruka-greska"><?= e($greske['opce']) ?></div><?php endif; ?>

        <form action="/kontakt.php" method="post" novalidate>
          <?= csrf_field() ?>
          <div class="hp-field" aria-hidden="true">
            <label for="web">Ostavite prazno</label>
            <input type="text" id="web" name="web" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-grid-2">
            <div class="form-row">
              <label for="ime">Ime i prezime</label>
              <input type="text" id="ime" name="ime" value="<?= e($podaci['ime']) ?>" class="<?= isset($greske['ime']) ? 'input-error' : '' ?>" required>
              <?php if (isset($greske['ime'])): ?><p class="error-text"><?= e($greske['ime']) ?></p><?php endif; ?>
            </div>
            <div class="form-row">
              <label for="email">E-mail</label>
              <input type="email" id="email" name="email" value="<?= e($podaci['email']) ?>" class="<?= isset($greske['email']) ? 'input-error' : '' ?>" required>
              <?php if (isset($greske['email'])): ?><p class="error-text"><?= e($greske['email']) ?></p><?php endif; ?>
            </div>
          </div>

          <div class="form-row">
            <label for="naslov">Naslov</label>
            <input type="text" id="naslov" name="naslov" value="<?= e($podaci['naslov']) ?>" class="<?= isset($greske['naslov']) ? 'input-error' : '' ?>" required>
            <?php if (isset($greske['naslov'])): ?><p class="error-text"><?= e($greske['naslov']) ?></p><?php endif; ?>
          </div>

          <div class="form-row">
            <label for="poruka">Poruka</label>
            <textarea id="poruka" name="poruka" rows="6" class="<?= isset($greske['poruka']) ? 'input-error' : '' ?>" required><?= e($podaci['poruka']) ?></textarea>
            <?php if (isset($greske['poruka'])): ?><p class="error-text"><?= e($greske['poruka']) ?></p><?php endif; ?>
          </div>

          <button type="submit" class="btn btn-primary btn-block">Pošalji poruku</button>
        </form>
      </div>

      <div>
        <h3 style="font-size:18px;margin-bottom:14px;">Drugi načini kontakta</h3>
        <p style="margin-bottom:10px;"><strong>E-mail:</strong> podrska@gamezone.hr</p>
        <p style="margin-bottom:10px;"><strong>Telefon:</strong> +385 1 234 5678</p>
        <p style="margin-bottom:10px;"><strong>Radno vrijeme:</strong> pon-pet, 9-17h</p>
        <p style="margin-top:24px;">Adresa: Vrbik 8, 10000 Zagreb, Hrvatska</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
