<?php
require_once __DIR__ . '/includes/config.php';

if (is_logged_in()) {
    redirect('/moj-racun.php');
}

$aktivna_stranica = 'prijava';
$page_title = 'Prijava - GameZone';

$email = '';
$greske = [];

// ---- Jednostavno ograničenje broja pokušaja (brute-force zaštita) ------
// Bez vanjskih servisa: brojimo neuspjele pokušaje po sesiji i privremeno
// blokiramo daljnje pokušaje. U produkcijskoj aplikaciji ovo bi se pratilo
// po IP adresi/bazi, ali sesijski pristup zadovoljava potrebe ovog projekta.
$_SESSION['login_pokusaji'] = $_SESSION['login_pokusaji'] ?? 0;
$_SESSION['login_blokiran_do'] = $_SESSION['login_blokiran_do'] ?? 0;
$blokiran = time() < $_SESSION['login_blokiran_do'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$blokiran) {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $greske['opce'] = 'Sigurnosna provjera nije uspjela. Pokušajte ponovno.';
    } elseif (!empty($_POST['web'])) {
        // Honeypot polje ispunjeno -> vjerojatno bot. Tiho odbijamo bez detalja.
        $greske['opce'] = 'Prijava trenutno nije moguća.';
    } else {
        $email = trim((string)($_POST['email'] ?? ''));
        $lozinka = (string)($_POST['lozinka'] ?? '');

        $stmt = $pdo->prepare('SELECT * FROM korisnici WHERE email = ?');
        $stmt->execute([$email]);
        $korisnik = $stmt->fetch();

        // Namjerno generička poruka greške - ne otkrivamo postoji li email u bazi
        // (sprječava enumeraciju korisničkih računa).
        if ($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
            session_regenerate_id(true); // sprječava session fixation napad
            $_SESSION['user_id'] = $korisnik['id'];
            $_SESSION['user_role'] = $korisnik['uloga'];
            $_SESSION['user_name'] = $korisnik['ime'];
            $_SESSION['user_email'] = $korisnik['email'];
            unset($_SESSION['login_pokusaji'], $_SESSION['login_blokiran_do']);

            flash_set('success', 'Dobrodošli natrag, ' . $korisnik['ime'] . '!');
            redirect($korisnik['uloga'] === 'admin' ? '/admin/index.php' : '/moj-racun.php');
        } else {
            $_SESSION['login_pokusaji']++;
            if ($_SESSION['login_pokusaji'] >= 5) {
                $_SESSION['login_blokiran_do'] = time() + 60; // 60 sekundi blokade
                $_SESSION['login_pokusaji'] = 0;
            }
            $greske['opce'] = 'Pogrešan e-mail ili lozinka.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container text-center">
    <div class="form-card" style="margin:0 auto;text-align:left;">
      <span class="eyebrow">Dobrodošli natrag</span>
      <h2 style="margin-bottom:24px;">Prijava</h2>

      <?php if ($blokiran): ?>
        <div class="flash poruka-greska">Previše neuspjelih pokušaja. Pokušajte ponovno za malo manje od minute.</div>
      <?php else: ?>
        <?php if (isset($greske['opce'])): ?><div class="flash poruka-greska"><?= e($greske['opce']) ?></div><?php endif; ?>

        <form action="/prijava.php" method="post" novalidate>
          <?= csrf_field() ?>
          <div class="hp-field" aria-hidden="true">
            <label for="web">Ostavite prazno</label>
            <input type="text" id="web" name="web" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-row">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
          </div>
          <div class="form-row">
            <label for="lozinka">Lozinka</label>
            <input type="password" id="lozinka" name="lozinka" required>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Prijavi se</button>
        </form>
      <?php endif; ?>

      <p style="margin-top:20px;font-size:13.5px;">Nemate račun? <a href="/registracija.php" style="color:var(--accent-lime);">Registrirajte se</a></p>
      <p style="margin-top:8px;font-size:12px;">Demo admin pristup: <code>admin@gamezone.hr</code> / <code>Admin123!</code></p>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
