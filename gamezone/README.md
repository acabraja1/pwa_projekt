# GameZone — Online Trgovina Videoigrama

> **Projektni zadatak** · Kolegij: Web programiranje · Visoka tehnička škola u Zagrebu (TVZ)

---

## Sadržaj

1. [Opis projekta](#opis-projekta)
2. [Pokretanje na XAMPP-u](#pokretanje-na-xampp-u)
3. [Struktura projekta](#struktura-projekta)
4. [Demo pristup](#demo-pristup)
5. [Pregled po fazama zadatka](#pregled-po-fazama-zadatka)
6. [Implementirane sigurnosne mjere](#implementirane-sigurnosne-mjere)

---

## Opis projekta

GameZone je funkcionalna web aplikacija za online prodaju videoigara izrađena u PHP-u i MySQL-u.
Aplikacija podržava:

- Pregledavanje kataloga po kategorijama (Akcija, Avantura, Sport, Strategija, RPG)
- Pregled pojedinih proizvoda s opisom i slikama
- Session-based košaricu s ažuriranjem količina
- Registraciju i prijavu korisnika (bcrypt lozinke)
- Završetak narudžbe s pohranom u bazu (transakcija)
- Kontakt formu s pohranom poruka
- Admin sučelje: upravljanje proizvodima, narudžbama i porukama

---

## Pokretanje na XAMPP-u

### Korak 1 — Kopirajte projekt

Raspakirajte `gamezone.zip` i kopirajte mapu `gamezone/` u:

- **Windows:** `C:\xampp\htdocs\gamezone\`
- **macOS/Linux:** `/Applications/XAMPP/htdocs/gamezone/`

### Korak 2 — Pokrenite XAMPP servise

Otvorite **XAMPP Control Panel** i pokrenite:
- ✅ **Apache**
- ✅ **MySQL**

### Korak 3 — Uvezite bazu podataka

1. Otvorite preglednik i idite na: `http://localhost/phpmyadmin`
2. Kliknite **"New"** (lijevo) i kreirajte novu bazu pod imenom **`gamezone`**
3. Odaberite tek kreiranu bazu (`gamezone`) u lijevom stupcu
4. Kliknite karticu **"Import"** na vrhu
5. Kliknite **"Choose file"** i odaberite datoteku `gamezone/sql/gamezone.sql`
6. Kliknite **"Go"** (dno stranice) — uvoz traje nekoliko sekundi

### Korak 4 — (Preporučeno) Kreirajte ograničenog korisnika baze

Umjesto korištenja root korisnika, sigurnije je kreirati namjenskog korisnika.
U phpMyAdmin kliknite karticu **SQL** i izvršite:

```sql
CREATE USER 'gamezone_user'@'localhost' IDENTIFIED BY 'GZpassword_2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON gamezone.* TO 'gamezone_user'@'localhost';
FLUSH PRIVILEGES;
```

Ovo je primjer dobre prakse — aplikacija koristi samo ovlasti koje zaista treba (načelo minimalnih privilegija).

### Korak 5 — Ažurirajte konfiguraciju (ako niste kreirali gamezone_user)

Ako želite koristiti XAMPP-ov zadani `root` bez lozinke, otvorite `includes/config.php`
i promijenite:

```php
define('DB_USER', 'root');      // bio: 'gamezone_user'
define('DB_PASS', '');           // bio: 'GZpassword_2026!'
```

### Korak 6 — Otvorite stranicu

Idite na: **`http://localhost/gamezone/index.php`**

---

## Struktura projekta

```
gamezone/
├── index.php               ← Početna stranica s katalogom
├── kategorija.php          ← Popis po kategoriji
├── proizvod.php            ← Detalj proizvoda
├── kosarica.php            ← Košarica (session)
├── narudzba.php            ← Obrazac za narudžbu
├── potvrda.php             ← Potvrda narudžbe
├── prijava.php             ← Prijava korisnika
├── registracija.php        ← Registracija korisnika
├── moj-racun.php           ← Korisnički profil i narudžbe
├── odjava.php              ← Odjava (session destroy)
├── kontakt.php             ← Kontakt forma
├── o-nama.php              ← Statička stranica "O nama"
│
├── includes/
│   ├── config.php          ← PDO spajanje, sigurnosne opcije sesije, headeri
│   ├── functions.php       ← CSRF, flash poruke, escaping, helper funkcije
│   ├── header.php          ← Globalno zaglavlje (nav, logo, cart badge)
│   ├── footer.php          ← Globalni footer i JS
│   └── kartica-proizvoda.php ← Reusable product card partial
│
├── admin/
│   ├── index.php           ← Admin dashboard (statistike)
│   ├── proizvodi.php       ← Lista proizvoda s akcijama
│   ├── proizvod-forma.php  ← Dodaj/uredi proizvod (+ upload slike)
│   ├── obrisi-proizvod.php ← POST-only brisanje proizvoda
│   ├── narudzbe.php        ← Pregled i ažuriranje statusa narudžbi
│   ├── poruke.php          ← Pregled kontakt poruka
│   └── includes/
│       ├── admin_auth.php  ← Guard: provjera admin uloge
│       ├── admin_header.php ← Admin zaglavlje sa sidebar navigacijom
│       └── admin_footer.php ← Admin footer
│
├── css/
│   └── style.css           ← Kompletan CSS (dark gaming tema, responsive)
│
├── js/
│   └── script.js           ← Mobile nav toggle, confirm dialozi, flash auto-fade
│
├── images/
│   └── products/           ← 15 generiranih SVG naslovnica (originalni vektorski art)
│
├── uploads/
│   └── proizvodi/          ← Admin upload direktorij za slike
│       └── .htaccess       ← Blokira PHP izvršavanje uploadanih datoteka
│
├── sql/
│   └── gamezone.sql        ← Kompletna baza (shema + seed podaci)
│
├── .htaccess               ← Sigurnosne direktive za Apache
├── generate_covers.php     ← (Bonus) Skripta za generiranje SVG naslovnica
└── README.md               ← Ova datoteka
```

---

## Demo pristup

| Uloga       | E-mail                  | Lozinka   |
|-------------|-------------------------|-----------|
| **Admin**   | admin@gamezone.hr       | Admin123! |
| **Kupac**   | *(registracija slobodna)* | —        |

**Admin sučelje:** `http://localhost/gamezone/admin/index.php`

---

## Pregled po fazama zadatka

### Faza 1 — HTML/CSS

| Datoteka/Direktorij | Opis |
|---|---|
| `css/style.css` | Kompletan stylesheet (~520 linija): CSS varijable, dark tema, grid layout, kartice, forme, tablice, responsive breakpointi (980px, 700px) |
| `includes/header.php` | Semantička navigacija, logo, ikone košarice i prijave |
| `includes/footer.php` | 4-stupčani footer |
| `index.php` | Hero sekcija, 3-po-redu grid kataloga, filtri kategorija |
| `o-nama.php` | Statička stranica |
| `images/products/` | 15 originalnih SVG ilustracija (generiranih skriptom, ne kopirani sadržaj) |

### Faza 2 — Forme i PHP

| Datoteka | Opis |
|---|---|
| `registracija.php` | Obrazac s potpunom validacijom (ime, email, lozinka politika, potvrda) |
| `prijava.php` | Prijava s validacijom, generička poruka greške |
| `kontakt.php` | Kontakt forma s validacijom (ime, email, naslov, poruka, dužina) |
| `narudzba.php` | Checkout obrazac: ime, adresa, email, telefon, poštanski broj — sve validirano regex/filter_var |
| `kosarica.php` | POST akcije za dodaj/ažuriraj/ukloni/isprazni s validacijom |
| `moj-racun.php` | Prikaz podataka prijavljenog korisnika |
| `admin/proizvod-forma.php` | Forma za dodaj/uredi s upload-om slike |

### Faza 3 — PHP i MySQL

| Opis |
|---|
| PDO s prepared statements kroz cijelu aplikaciju |
| Baza: `kategorije`, `korisnici`, `proizvodi`, `narudzbe`, `narudzba_stavke`, `poruke` |
| Seed podaci: 5 kategorija, 15 proizvoda, 1 admin korisnik |
| Transakcija u `narudzba.php`: INSERT narudžba + stavke + dekrementiranje zalihe atomično |
| Snapshot podataka u `narudzba_stavke` (naziv i cijena se kopiraju u trenutku narudžbe) |
| Admin CRUD: lista, dodaj, uredi, obriši proizvode; pregled i statusiranje narudžbi |
| Query JOIN u listama (kategorija naziv uz svaki proizvod) |

### Faza 4 — Sigurnost web aplikacija

Detaljno opisano u sljedećem poglavlju.

---

## Implementirane sigurnosne mjere

### 1. Zaštita od SQL Injection
Svaki upit koji koristi korisničke podatke koristi **PDO prepared statements** s bound parametrima.
Nema interpolacije korisničkih podataka u SQL stringove. `PDO::ATTR_EMULATE_PREPARES = false` forsira prave prepared statements.

```php
// Primjer iz proizvod.php
$stmt = $pdo->prepare('SELECT * FROM proizvodi WHERE id = ?');
$stmt->execute([$id]);
```

### 2. Zaštita od XSS (Cross-Site Scripting)
Svaki podatak koji se ispisuje u HTML prolazi kroz funkciju `e()` koja poziva `htmlspecialchars()` s `ENT_QUOTES` i `UTF-8`.
Nema mjesta u aplikaciji gdje se korisnički unos ispisuje bez escapanja.

```php
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
```

### 3. CSRF zaštita
Svaka POST forma sadrži skriveno polje s CSRF tokenom vezanim uz sesiju.
Token se provjerava s `hash_equals()` radi zaštite od timing napada.

```php
// U svakoj formi:
<?= csrf_field() ?>

// Na svakom POST handleru:
if (!csrf_verify($_POST['csrf_token'] ?? null)) { ... }
```

### 4. Sigurno hashiranje lozinki
Lozinke se nikad ne pohranjuju u plaintext. Koristi se `password_hash()` s `PASSWORD_DEFAULT` (bcrypt, cost faktor 10+).
Provjera se vrši isključivo s `password_verify()`.

### 5. Zaštita od Session Fixation
Nakon uspješne prijave poziva se `session_regenerate_id(true)` koji zamjenjuje session ID i briše staru sesiju.

### 6. Sigurne opcije sesije
Postavljene prije `session_start()` u `config.php`:
- `session.use_strict_mode = 1`
- `session.cookie_httponly = 1` (kolačić nedostupan JavaScriptu)
- `session.cookie_samesite = Lax` (zaštita od CSRF napada)
- `session.cookie_secure` aktivan na HTTPS

### 7. Zaštita od IDOR (Insecure Direct Object Reference)
Na `potvrda.php` narudžba se prikazuje samo ako:
- Gostujući korisnik ima `$_SESSION['zadnja_narudzba_id']` koji odgovara, ILI
- Prijavljeni korisnik je vlasnik narudžbe (`korisnik_id = $_SESSION['user_id']`)

Nije moguće vidjeti tuđe narudžbe mijenjanjem `?id=` u URL-u.

### 8. Honeypot zaštita od botova
Skriveno polje `name="web"` koje legitimni korisnici ne mogu vidjeti ni ispuniti.
Botovi koji automatski ispunjavaju forme bit će tiho odbijeni.

### 9. Brute-Force zaštita na prijavi
Session-based brojač neuspješnih pokušaja. Nakon 5 uzastopnih grešaka,
prijava se blokira 60 sekundi.

### 10. Generička poruka greške pri prijavi
Ista poruka bez obzira pogreška li email ili lozinka — sprječava **enumeraciju korisnika**.

### 11. Sigurni file upload u adminu
- Whitelist MIME tipova (jpeg, png, webp) provjeren s `finfo` (ne `$_FILES['type']`!)
- Whitelist ekstenzija (jpg, jpeg, png, webp)
- Maksimalna veličina: 2 MB
- Nasumično generiran naziv datoteke (`bin2hex(random_bytes(8))`) sprječava path traversal i overwrite
- Upload direktorij zaštićen `.htaccess` koji blokira izvršavanje PHP datoteka

### 12. Sigurnosna HTTP zaglavlja
Postavljeno u `config.php` i `.htaccess`:
- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `Referrer-Policy: strict-origin-when-cross-origin`

### 13. Načelo minimalnih privilegija (DB korisnik)
Aplikacijski DB korisnik `gamezone_user` ima samo `SELECT, INSERT, UPDATE, DELETE`
na bazi `gamezone` — bez `DROP`, `ALTER`, `CREATE` i sl.

### 14. Zaštita direktorija
- `includes/.htaccess` — zabranjuje direktan pristup PHP datotekama u `includes/`
- `sql/.htaccess` — zabranjuje direktan pristup SQL dump datoteci
- `uploads/proizvodi/.htaccess` — zabranjuje izvršavanje PHP u upload direktoriju
- Root `.htaccess` — onemogućuje Directory Listing i skriva Server Signature

### 15. Deaktiviran prikaz grešaka u produkciji
`display_errors = Off` u `config.php` — PHP greške se logiraju, ali ne prikazuju posjetiteljima.
