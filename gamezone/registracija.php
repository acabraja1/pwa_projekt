<?php
require_once __DIR__ . '/includes/config.php';

if (is_logged_in()) {
    redirect('/moj-racun.php');
}

$aktivna_stranica = 'registracija';
$page_title = 'Registracija - GameZone';

$podaci = ['ime' => '', 'prezime' => '', 'email' => ''];
$greske = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $greske['opce'] = 'Sigurnosna provjera nije uspjela. Pokušajte ponovno.';
    } elseif (!empty($_POST['web'])) {
        $greske['opce'] = 'Registracija trenutno nije moguća.'; // honeypot
    } else {
        $podaci['ime'] = trim((string)($_POST['ime'] ?? ''));
        $podaci['prezime'] = trim((string)($_POST['prezime'] ?? ''));
        $podaci['email'] = trim((string)($_POST['email'] ?? ''));
        $lozinka = (string)($_POST['lozinka'] ?? '');
        $potvrda = (string)($_POST['potvrda_lozinke'] ?? '');

        if ($podaci['ime'] === '' || mb_strlen($podaci['ime']) > 60) {
            $greske['ime'] = 'Unesite ispravno ime.';
        }
        if ($podaci['prezime'] === '' || mb_strlen($podaci['prezime']) > 60) {
            $greske['prezime'] = 'Unesite ispravno prezime.';
        }
        if (!filter_var($podaci['email'], FILTER_VALIDATE_EMAIL)) {
            $greske['email'] = 'Unesite ispravnu e-mail adresu.';
        }
        if (mb_strlen($lozinka) < 8 || !preg_match('/[A-Za-z]/', $lozinka) || !preg_match('/[0-9]/', $lozinka)) {
            $greske['lozinka'] = 'Lozinka mora imati najmanje 8 znakova te sadržavati barem jedno slovo i jedan broj.';
        }
        if ($lozinka !== $potvrda) {
            $greske['potvrda_lozinke'] = 'Lozinke se ne podudaraju.';
        }

        if (!$greske) {
            // provjera postoji li već korisnik s tim emailom (prepared statement)
            $stmt = $pdo->prepare('SELECT id FROM korisnici WHERE email = ?');
            $stmt->execute([$podaci['email']]);
            if ($stmt->fetch()) {
                $greske['email'] = 'Korisnik s tom e-mail adresom već postoji.';
            }
        }

        if (!$greske) {
            $hash = password_hash($lozinka, PASSWORD_DEFAULT); // bcrypt, nikad ne spremati plain-text
            $stmt = $pdo->prepare(
                'INSERT INTO korisnici (ime, prezime, email, lozinka, uloga) VALUES (?, ?, ?, ?, "kupac")'
            );
            $stmt->execute([$podaci['ime'], $podaci['prezime'], $podaci['email'], $hash]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['user_role'] = 'kupac';
            $_SESSION['user_name'] = $podaci['ime'];
            $_SESSION['user_email'] = $podaci['email'];

            flash_set('success', 'Račun je uspješno kreiran. Dobrodošli, ' . $podaci['ime'] . '!');
            redirect('/moj-racun.php');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container text-center">
    <div class="form-card" style="margin:0 auto;text-align:left;">
      <span class="eyebrow">Pridružite se</span>
      <h2 style="margin-bottom:24px;">Registracija</h2>

      <?php if (isset($greske['opce'])): ?><div class="flash poruka-greska"><?= e($greske['opce']) ?></div><?php endif; ?>

      <form action="/registracija.php" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="hp-field" aria-hidden="true">
          <label for="web">Ostavite prazno</label>
          <input type="text" id="web" name="web" tabindex="-1" autocomplete="off">
        </div>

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

        <div class="form-grid-2">
          <div class="form-row">
            <label for="lozinka">Lozinka</label>
            <input type="password" id="lozinka" name="lozinka" class="<?= isset($greske['lozinka']) ? 'input-error' : '' ?>" required>
            <?php if (isset($greske['lozinka'])): ?><p class="error-text"><?= e($greske['lozinka']) ?></p><?php else: ?><p class="hint">Najmanje 8 znakova, slovo i broj.</p><?php endif; ?>
          </div>
          <div class="form-row">
            <label for="potvrda_lozinke">Potvrda lozinke</label>
            <input type="password" id="potvrda_lozinke" name="potvrda_lozinke" class="<?= isset($greske['potvrda_lozinke']) ? 'input-error' : '' ?>" required>
            <?php if (isset($greske['potvrda_lozinke'])): ?><p class="error-text"><?= e($greske['potvrda_lozinke']) ?></p><?php endif; ?>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Kreiraj račun</button>
      </form>

      <p style="margin-top:20px;font-size:13.5px;">Već imate račun? <a href="/prijava.php" style="color:var(--accent-lime);">Prijavite se</a></p>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
