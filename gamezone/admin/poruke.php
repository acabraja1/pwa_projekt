<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/includes/admin_auth.php';

$admin_aktivna = 'poruke';
$page_title = 'Poruke';

// Označi poruku kao pročitanu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['oznaci_procitano'])) {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sigurnosna provjera nije uspjela.');
    } else {
        $p_id = filter_input(INPUT_POST, 'poruka_id', FILTER_VALIDATE_INT);
        if ($p_id) {
            $pdo->prepare('UPDATE poruke SET procitano = 1 WHERE id = ?')->execute([$p_id]);
        }
    }
    redirect('/admin/poruke.php');
}

$prikazi = $_GET['prikaz'] ?? 'nove';
$sql = 'SELECT * FROM poruke ' . ($prikazi === 'sve' ? '' : 'WHERE procitano = 0') . ' ORDER BY datum DESC';
$poruke = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/includes/admin_header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:14px;">
  <h1>Poruke</h1>
  <div style="display:flex;gap:8px;">
    <a href="/admin/poruke.php?prikaz=nove" class="btn btn-sm <?= $prikazi !== 'sve' ? 'btn-primary' : 'btn-ghost' ?>">Nove</a>
    <a href="/admin/poruke.php?prikaz=sve" class="btn btn-sm <?= $prikazi === 'sve' ? 'btn-primary' : 'btn-ghost' ?>">Sve</a>
  </div>
</div>

<?php if (!$poruke): ?>
  <p style="color:var(--text-muted);"><?= $prikazi === 'sve' ? 'Nema poruka.' : 'Nema novih poruka.' ?></p>
<?php else: ?>
  <?php foreach ($poruke as $p): ?>
    <div class="form-card wide" style="margin-bottom:18px;opacity:<?= $p['procitano'] ? '0.6' : '1' ?>;">
      <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:12px;margin-bottom:12px;">
        <div>
          <strong><?= e($p['naslov']) ?></strong>
          <p style="font-size:13px;color:var(--text-muted);margin:4px 0 0;">
            Od: <?= e($p['ime']) ?> &lt;<?= e($p['email']) ?>&gt; &mdash; <?= e(date('d.m.Y. H:i', strtotime($p['datum']))) ?>
          </p>
        </div>
        <?php if (!$p['procitano']): ?>
          <form action="/admin/poruke.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="oznaci_procitano" value="1">
            <input type="hidden" name="poruka_id" value="<?= (int)$p['id'] ?>">
            <button type="submit" class="btn btn-ghost btn-sm">Označi pročitano</button>
          </form>
        <?php else: ?>
          <span style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">✓ Pročitano</span>
        <?php endif; ?>
      </div>
      <p style="white-space:pre-wrap;margin:0;font-size:14px;"><?= e($p['poruka']) ?></p>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
