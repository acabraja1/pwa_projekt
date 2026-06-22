<?php
/**
 * admin/proizvod-forma.php
 * Forma za dodavanje i uređivanje proizvoda.
 * Sigurnost upload-a slike: provjera MIME tipa, whitelist ekstenzija,
 * ograničenje veličine, nasumično ime datoteke, sprječavanje PHP izvršavanja
 * u direktoriju (via .htaccess - pogledaj uploads/proizvodi/.htaccess).
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/includes/admin_auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$uredi = (bool)$id;

$admin_aktivna = $uredi ? 'proizvodi' : 'novi-proizvod';
$page_title = $uredi ? 'Uredi proizvod' : 'Novi proizvod';

$kategorije = dohvati_kategorije($pdo);
$greske = [];

// Zadane vrijednosti
$podaci = [
    'naziv' => '', 'kategorija_id' => '', 'opis_kratki' => '',
    'opis_dugi' => '', 'cijena' => '', 'izdavac' => '',
    'datum_izlaska' => '', 'kolicina' => 0, 'istaknuto' => 0,
    'slika' => '',
];

// Ako uređujemo - dohvati postojeće podatke
if ($uredi) {
    $stmt = $pdo->prepare('SELECT * FROM proizvodi WHERE id = ?');
    $stmt->execute([$id]);
    $postojeci = $stmt->fetch();
    if (!$postojeci) {
        flash_set('error', 'Proizvod nije pronađen.');
        redirect('/admin/proizvodi.php');
    }
    $podaci = array_merge($podaci, $postojeci);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $greske['opce'] = 'Sigurnosna provjera nije uspjela.';
    } else {
        // --- Validacija tekstualnih polja ---
        $podaci['naziv'] = trim((string)($_POST['naziv'] ?? ''));
        $podaci['kategorija_id'] = filter_input(INPUT_POST, 'kategorija_id', FILTER_VALIDATE_INT);
        $podaci['opis_kratki'] = trim((string)($_POST['opis_kratki'] ?? ''));
        $podaci['opis_dugi'] = trim((string)($_POST['opis_dugi'] ?? ''));
        $podaci['cijena'] = $_POST['cijena'] ?? '';
        $podaci['izdavac'] = trim((string)($_POST['izdavac'] ?? ''));
        $podaci['datum_izlaska'] = trim((string)($_POST['datum_izlaska'] ?? ''));
        $podaci['kolicina'] = filter_input(INPUT_POST, 'kolicina', FILTER_VALIDATE_INT) ?? 0;
        $podaci['istaknuto'] = !empty($_POST['istaknuto']) ? 1 : 0;

        if ($podaci['naziv'] === '' || mb_strlen($podaci['naziv']) > 120) {
            $greske['naziv'] = 'Unesite naziv proizvoda (maks. 120 znakova).';
        }
        if (!$podaci['kategorija_id']) {
            $greske['kategorija_id'] = 'Odaberite kategoriju.';
        }
        if ($podaci['opis_kratki'] === '' || mb_strlen($podaci['opis_kratki']) > 300) {
            $greske['opis_kratki'] = 'Kratki opis je obavezan (maks. 300 znakova).';
        }
        if ($podaci['opis_dugi'] === '') {
            $greske['opis_dugi'] = 'Dugi opis je obavezan.';
        }
        $cijena_float = filter_var(str_replace(',', '.', $podaci['cijena']), FILTER_VALIDATE_FLOAT);
        if ($cijena_float === false || $cijena_float < 0) {
            $greske['cijena'] = 'Unesite ispravnu cijenu.';
        }
        if ($podaci['kolicina'] === false || $podaci['kolicina'] < 0) {
            $greske['kolicina'] = 'Unesite ispravnu količinu.';
        }

        // --- Sigurna obrada upload-a slike ---
        $nova_slika_filename = $podaci['slika']; // zadrži postojeću ako nema novu
        if (isset($_FILES['slika']) && $_FILES['slika']['error'] === UPLOAD_ERR_OK) {
            $dozvoljeni_mime = ['image/jpeg', 'image/png', 'image/webp'];
            $dozvoljene_ext  = ['jpg', 'jpeg', 'png', 'webp'];
            $max_velicina_b  = 2 * 1024 * 1024; // 2 MB

            $tmp_path = $_FILES['slika']['tmp_name'];
            $originalno_ime = $_FILES['slika']['name'];
            $velicina = $_FILES['slika']['size'];

            // 1. Provjera veličine
            if ($velicina > $max_velicina_b) {
                $greske['slika'] = 'Slika ne smije biti veća od 2 MB.';
            } else {
                // 2. Provjera stvarnog MIME tipa (ne oslanjamo se na $_FILES['type'] koji dolazi od klijenta!)
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $pravi_mime = $finfo->file($tmp_path);
                if (!in_array($pravi_mime, $dozvoljeni_mime, true)) {
                    $greske['slika'] = 'Dozvoljeni formati su JPG, PNG i WebP.';
                } else {
                    // 3. Provjera ekstenzije (dvostruka sigurnost)
                    $ext = strtolower(pathinfo($originalno_ime, PATHINFO_EXTENSION));
                    if (!in_array($ext, $dozvoljene_ext, true)) {
                        $greske['slika'] = 'Neispravna ekstenzija datoteke.';
                    } else {
                        // 4. Generiranje nasumičnog naziva datoteke (sprječava overwrite i path traversal)
                        $novi_naziv = bin2hex(random_bytes(8)) . '.' . $ext;
                        $odrediste = __DIR__ . '/../uploads/proizvodi/' . $novi_naziv;
                        if (!move_uploaded_file($tmp_path, $odrediste)) {
                            $greske['slika'] = 'Greška pri pohrani slike. Pokušajte ponovo.';
                        } else {
                            // Briši staru sliku ako postoji i nije SVG iz defaultnog seta
                            if ($podaci['slika'] && !str_ends_with($podaci['slika'], '.svg')) {
                                $stara = __DIR__ . '/../uploads/proizvodi/' . $podaci['slika'];
                                if (file_exists($stara)) {
                                    @unlink($stara);
                                }
                            }
                            $nova_slika_filename = $novi_naziv;
                        }
                    }
                }
            }
        } elseif (!$uredi && !$podaci['slika']) {
            $greske['slika'] = 'Slika je obavezna za novi proizvod.';
        }

        if (!$greske) {
            $slug = slugify($podaci['naziv']);

            if ($uredi) {
                $stmt = $pdo->prepare(
                    'UPDATE proizvodi SET naziv=?, slug=?, kategorija_id=?, opis_kratki=?, opis_dugi=?,
                     cijena=?, slika=?, izdavac=?, datum_izlaska=?, kolicina=?, istaknuto=?
                     WHERE id=?'
                );
                $stmt->execute([
                    $podaci['naziv'], $slug, $podaci['kategorija_id'],
                    $podaci['opis_kratki'], $podaci['opis_dugi'],
                    $cijena_float, $nova_slika_filename,
                    $podaci['izdavac'], $podaci['datum_izlaska'] ?: null,
                    (int)$podaci['kolicina'], $podaci['istaknuto'],
                    $id,
                ]);
                flash_set('success', 'Proizvod je uspješno ažuriran.');
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO proizvodi (naziv, slug, kategorija_id, opis_kratki, opis_dugi,
                     cijena, slika, izdavac, datum_izlaska, kolicina, istaknuto)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?)'
                );
                $stmt->execute([
                    $podaci['naziv'], $slug, $podaci['kategorija_id'],
                    $podaci['opis_kratki'], $podaci['opis_dugi'],
                    $cijena_float, $nova_slika_filename,
                    $podaci['izdavac'], $podaci['datum_izlaska'] ?: null,
                    (int)$podaci['kolicina'], $podaci['istaknuto'],
                ]);
            }
            redirect('/admin/proizvodi.php');
        }
    }
}

require_once __DIR__ . '/includes/admin_header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:14px;">
  <h1><?= $uredi ? 'Uredi proizvod' : 'Novi proizvod' ?></h1>
  <a href="/admin/proizvodi.php" class="btn btn-ghost">← Natrag na listu</a>
</div>

<div class="form-card wide">
  <?php if (isset($greske['opce'])): ?><div class="flash poruka-greska"><?= e($greske['opce']) ?></div><?php endif; ?>

  <form action="/admin/proizvod-forma.php<?= $uredi ? '?id=' . (int)$id : '' ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <div class="form-grid-2">
      <div class="form-row">
        <label for="naziv">Naziv *</label>
        <input type="text" id="naziv" name="naziv" value="<?= e($podaci['naziv']) ?>" class="<?= isset($greske['naziv']) ? 'input-error' : '' ?>" required>
        <?php if (isset($greske['naziv'])): ?><p class="error-text"><?= e($greske['naziv']) ?></p><?php endif; ?>
      </div>
      <div class="form-row">
        <label for="kategorija_id">Kategorija *</label>
        <select id="kategorija_id" name="kategorija_id" class="<?= isset($greske['kategorija_id']) ? 'input-error' : '' ?>">
          <option value="">— Odaberi kategoriju —</option>
          <?php foreach ($kategorije as $k): ?>
            <option value="<?= (int)$k['id'] ?>" <?= $podaci['kategorija_id'] == $k['id'] ? 'selected' : '' ?>><?= e($k['naziv']) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($greske['kategorija_id'])): ?><p class="error-text"><?= e($greske['kategorija_id']) ?></p><?php endif; ?>
      </div>
    </div>

    <div class="form-row">
      <label for="opis_kratki">Kratki opis * <span style="color:var(--text-muted);font-size:12px;">(prikazuje se na kartici)</span></label>
      <textarea id="opis_kratki" name="opis_kratki" rows="2" class="<?= isset($greske['opis_kratki']) ? 'input-error' : '' ?>"><?= e($podaci['opis_kratki']) ?></textarea>
      <?php if (isset($greske['opis_kratki'])): ?><p class="error-text"><?= e($greske['opis_kratki']) ?></p><?php endif; ?>
    </div>

    <div class="form-row">
      <label for="opis_dugi">Dugi opis * <span style="color:var(--text-muted);font-size:12px;">(prikazuje se na stranici proizvoda)</span></label>
      <textarea id="opis_dugi" name="opis_dugi" rows="6" class="<?= isset($greske['opis_dugi']) ? 'input-error' : '' ?>"><?= e($podaci['opis_dugi']) ?></textarea>
      <?php if (isset($greske['opis_dugi'])): ?><p class="error-text"><?= e($greske['opis_dugi']) ?></p><?php endif; ?>
    </div>

    <div class="form-grid-2">
      <div class="form-row">
        <label for="cijena">Cijena (€) *</label>
        <input type="text" id="cijena" name="cijena" value="<?= e($podaci['cijena']) ?>" placeholder="29.99" class="<?= isset($greske['cijena']) ? 'input-error' : '' ?>" required>
        <?php if (isset($greske['cijena'])): ?><p class="error-text"><?= e($greske['cijena']) ?></p><?php endif; ?>
      </div>
      <div class="form-row">
        <label for="kolicina">Količina na zalihi *</label>
        <input type="number" id="kolicina" name="kolicina" value="<?= (int)$podaci['kolicina'] ?>" min="0" class="<?= isset($greske['kolicina']) ? 'input-error' : '' ?>" required>
        <?php if (isset($greske['kolicina'])): ?><p class="error-text"><?= e($greske['kolicina']) ?></p><?php endif; ?>
      </div>
    </div>

    <div class="form-grid-2">
      <div class="form-row">
        <label for="izdavac">Izdavač</label>
        <input type="text" id="izdavac" name="izdavac" value="<?= e($podaci['izdavac']) ?>">
      </div>
      <div class="form-row">
        <label for="datum_izlaska">Datum izlaska</label>
        <input type="date" id="datum_izlaska" name="datum_izlaska" value="<?= e($podaci['datum_izlaska']) ?>">
      </div>
    </div>

    <div class="form-row">
      <label for="slika">Slika <?= !$uredi ? '*' : '' ?> <span style="color:var(--text-muted);font-size:12px;">(JPG, PNG, WebP — maks. 2 MB)</span></label>
      <?php if ($uredi && $podaci['slika']): ?>
        <p style="margin-bottom:8px;font-size:13px;">Trenutna slika:
          <img src="/images/products/<?= e($podaci['slika']) ?>" alt="" style="vertical-align:middle;width:70px;height:44px;object-fit:cover;margin-left:8px;border:1px solid var(--border-soft);">
        </p>
      <?php endif; ?>
      <input type="file" id="slika" name="slika" accept="image/jpeg,image/png,image/webp" class="<?= isset($greske['slika']) ? 'input-error' : '' ?>">
      <?php if (isset($greske['slika'])): ?><p class="error-text"><?= e($greske['slika']) ?></p><?php endif; ?>
    </div>

    <div class="form-row">
      <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
        <input type="checkbox" name="istaknuto" value="1" <?= $podaci['istaknuto'] ? 'checked' : '' ?>>
        Istakni na naslovnici
      </label>
    </div>

    <div style="display:flex;gap:14px;margin-top:8px;">
      <button type="submit" class="btn btn-primary"><?= $uredi ? 'Spremi promjene' : 'Dodaj proizvod' ?></button>
      <a href="/admin/proizvodi.php" class="btn btn-ghost">Odustani</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
