<?php
require_once __DIR__ . '/includes/config.php';

$aktivna_stranica = 'o-nama';
$page_title = 'O nama - GameZone';

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Naša priča</span>
        <h2>O nama</h2>
      </div>
    </div>

    <div class="hero-grid" style="padding:0;gap:60px;align-items:start;">
      <div>
        <p style="font-size:17px;line-height:1.7;margin-bottom:20px;">
          GameZone je hrvatska online trgovina videoigrama nastala iz strasti prema gaming kulturi i
          želje da igrači na jednom mjestu pronađu sve što trebaju - od eksplozivne akcije do
          opuštajućih RPG pustolovina.
        </p>
        <p style="line-height:1.75;margin-bottom:20px;">
          Pokrenuli smo GameZone 2023. godine s jednostavnom misijom: ponuditi pažljivo odabran
          katalog naslova, poštene cijene i brzu dostavu bez komplikacija. Vjerujemo da svaki igrač
          zaslužuje iskustvo kupnje koje je jednako ugodno kao i igra sama.
        </p>
        <p style="line-height:1.75;">
          Naš tim čine zaljubljenici u igre koji svakodnevno testiraju, recenziraju i biraju naslove
          u katalogu. Ako tražite nešto i ne možete pronaći - javite nam se, tu smo!
        </p>
      </div>

      <div>
        <div class="value-card" style="margin-bottom:20px;">
          <div class="vc-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
          </div>
          <h4>Povjerenje i sigurnost</h4>
          <p>Svaka transakcija zaštićena je modernim sigurnosnim protokolima. Vaši podaci nikad ne napuštaju zaštićeni sustav.</p>
        </div>
        <div class="value-card" style="margin-bottom:20px;">
          <div class="vc-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
          </div>
          <h4>Brza dostava</h4>
          <p>Narudžbe obrađujemo u roku 24 sata. Dostava diljem Hrvatske u 2-4 radna dana putem ovlaštenih prijevoznika.</p>
        </div>
        <div class="value-card">
          <div class="vc-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
          </div>
          <h4>Zajednica</h4>
          <p>Više od 3.000 zadovoljnih kupaca koji nam se vraćaju. Pratite nas i budite dio GameZone zajednice.</p>
        </div>
      </div>
    </div>

    <div style="margin-top:64px;text-align:center;">
      <a href="/kontakt.php" class="btn btn-primary">Kontaktirajte nas</a>
      <a href="/index.php" style="margin-left:14px;" class="btn btn-ghost">Pregledaj katalog</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
