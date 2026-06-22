<?php
/**
 * kartica-proizvoda.php
 * Djelomični predložak (partial) - očekuje varijablu $p (red iz tablice proizvodi,
 * uz pridruženo kategorija_naziv) u trenutnom opsegu. Uključuje se kroz include().
 */
?>
<article class="card-proizvod">
  <a href="/proizvod.php?id=<?= (int)$p['id'] ?>" class="thumb">
    <?php if (!empty($p['istaknuto'])): ?><span class="badge-istaknuto">Izdvojeno</span><?php endif; ?>
    <img src="/images/products/<?= e($p['slika']) ?>" alt="Naslovnica igre <?= e($p['naziv']) ?>" loading="lazy">
  </a>
  <div class="card-body">
    <span class="badge-kategorija"><?= e($p['kategorija_naziv']) ?></span>
    <h3><a href="/proizvod.php?id=<?= (int)$p['id'] ?>"><?= e($p['naziv']) ?></a></h3>
    <p class="opis-kratki"><?= e($p['opis_kratki']) ?></p>
    <div class="card-footer">
      <span class="price-tag"><?= format_cijena((float)$p['cijena']) ?></span>
      <form action="/kosarica.php" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="akcija" value="dodaj">
        <input type="hidden" name="proizvod_id" value="<?= (int)$p['id'] ?>">
        <button type="submit" class="btn btn-primary btn-sm">U košaricu</button>
      </form>
    </div>
  </div>
</article>
