<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/includes/admin_auth.php';

$admin_aktivna = 'narudzbe';
$page_title = 'Narudžbe';

// Filtriranje po statusu (opcionalno)
$filter_status = $_GET['status'] ?? '';
$dozvoljeni_statusi = ['zaprimljeno', 'u obradi', 'poslano', 'dostavljeno'];

$sql = 'SELECT * FROM narudzbe';
$params = [];
if ($filter_status && in_array($filter_status, $dozvoljeni_statusi, true)) {
    $sql .= ' WHERE status = ?';
    $params[] = $filter_status;
}
$sql .= ' ORDER BY datum DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$narudzbe = $stmt->fetchAll();

// Ažuriranje statusa narudžbe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['azuriraj_status'])) {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sigurnosna provjera nije uspjela.');
    } else {
        $n_id = filter_input(INPUT_POST, 'narudzba_id', FILTER_VALIDATE_INT);
        $novi_status = $_POST['novi_status'] ?? '';
        if ($n_id && in_array($novi_status, $dozvoljeni_statusi, true)) {
            $stmt = $pdo->prepare('UPDATE narudzbe SET status = ? WHERE id = ?');
            $stmt->execute([$novi_status, $n_id]);
            flash_set('success', 'Status narudžbe #' . $n_id . ' je ažuriran.');
        }
    }
    redirect('/admin/narudzbe.php');
}

require_once __DIR__ . '/includes/admin_header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;flex-wrap:wrap;gap:14px;">
  <h1>Narudžbe</h1>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a href="/admin/narudzbe.php" class="btn btn-sm <?= !$filter_status ? 'btn-primary' : 'btn-ghost' ?>">Sve</a>
    <?php foreach ($dozvoljeni_statusi as $s): ?>
      <a href="/admin/narudzbe.php?status=<?= e($s) ?>" class="btn btn-sm <?= $filter_status === $s ? 'btn-primary' : 'btn-ghost' ?>"><?= ucfirst(e($s)) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>Kupac</th><th>E-mail</th><th>Datum</th><th>Ukupno</th><th>Status</th><th>Akcija</th></tr></thead>
    <tbody>
      <?php foreach ($narudzbe as $n): ?>
        <tr>
          <td><a href="/potvrda.php?id=<?= (int)$n['id'] ?>" target="_blank">#<?= (int)$n['id'] ?></a></td>
          <td><?= e($n['ime'] . ' ' . $n['prezime']) ?></td>
          <td><?= e($n['email']) ?></td>
          <td><?= e(date('d.m.Y.', strtotime($n['datum']))) ?></td>
          <td><?= format_cijena((float)$n['ukupno']) ?></td>
          <td><?= e($n['status']) ?></td>
          <td>
            <form action="/admin/narudzbe.php" method="post" style="display:flex;gap:6px;align-items:center;">
              <?= csrf_field() ?>
              <input type="hidden" name="azuriraj_status" value="1">
              <input type="hidden" name="narudzba_id" value="<?= (int)$n['id'] ?>">
              <select name="novi_status" style="font-size:13px;padding:6px 8px;">
                <?php foreach ($dozvoljeni_statusi as $s): ?>
                  <option value="<?= e($s) ?>" <?= $n['status'] === $s ? 'selected' : '' ?>><?= ucfirst(e($s)) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn btn-ghost btn-sm">Spremi</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$narudzbe): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">Nema narudžbi.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
