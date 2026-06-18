<?php
require_once __DIR__ . '/../config.php';
require_admin();

if (($_GET['export'] ?? '') === 'csv') {
    $rows = $pdo->query("SELECT * FROM enquiries ORDER BY id DESC")->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="enquiries_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Name','Phone','Email','Message','Status','Notes','Created']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'],$r['name'],$r['phone'],$r['email'],$r['message'],$r['status'],$r['notes'],$r['created_at']]);
    }
    fclose($out);
    exit;
}

$page_title = 'Enquiries';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id > 0) {
        if ($action === 'status') {
            $st = in_array($_POST['status'] ?? '', ['new','contacted'], true) ? $_POST['status'] : 'new';
            $pdo->prepare("UPDATE enquiries SET status=:s WHERE id=:id")->execute([':s'=>$st, ':id'=>$id]);
            set_flash('success','Status updated.');
        } elseif ($action === 'notes') {
            $pdo->prepare("UPDATE enquiries SET notes=:n WHERE id=:id")->execute([':n'=>trim($_POST['notes'] ?? ''), ':id'=>$id]);
            set_flash('success','Note saved.');
        } elseif ($action === 'delete') {
            $pdo->prepare("DELETE FROM enquiries WHERE id=:id")->execute([':id'=>$id]);
            set_flash('success','Enquiry deleted.');
        }
    }
    redirect(SITE_URL . '/admin/enquiries.php');
}

$where = []; $params = [];
$search = trim($_GET['q'] ?? '');
$fstatus = trim($_GET['status'] ?? '');
if ($search !== '') { $where[] = "(name LIKE :q OR phone LIKE :q OR email LIKE :q OR message LIKE :q)"; $params[':q'] = "%$search%"; }
if ($fstatus !== '') { $where[] = "status = :st"; $params[':st'] = $fstatus; }
$sql = "SELECT * FROM enquiries" . ($where ? " WHERE " . implode(' AND ', $where) : "") . " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

require_once __DIR__ . '/includes/admin-header.php';
?>
<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-envelope-open-text"></i> Enquiries (<?= count($rows) ?>)</h2>
    <a class="btn btn-success btn-sm" href="?export=csv"><i class="fas fa-file-csv"></i> Export CSV</a>
  </div>
  <div class="card-body">
    <form method="get" class="toolbar" style="margin-bottom:18px">
      <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search...">
      <select name="status">
        <option value="">All Status</option>
        <?php foreach (['new','contacted'] as $s): ?><option value="<?= $s ?>" <?= $fstatus===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
      </select>
      <button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
      <a class="btn btn-light btn-sm" href="enquiries.php">Reset</a>
    </form>

    <?php if ($rows): ?>
    <div class="table-wrap"><table class="tbl">
      <thead><tr><th>Name</th><th>Contact</th><th>Message</th><th>Status</th><th>Notes</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><b><?= e($r['name']) ?></b><br><small style="color:var(--a-muted)"><?= e(date('d M Y', strtotime($r['created_at']))) ?></small></td>
          <td>
            <?php if($r['phone']): ?><?= e($r['phone']) ?><br><?php endif; ?>
            <?php if($r['email']): ?><small style="color:var(--a-muted)"><?= e($r['email']) ?></small><?php endif; ?>
          </td>
          <td style="max-width:260px;font-size:.84rem"><?= e($r['message']) ?></td>
          <td>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="status">
              <select name="status" onchange="this.form.submit()" style="padding:5px 8px;border-radius:8px;border:1px solid var(--a-line);font-weight:700">
                <option value="new" <?= $r['status']==='new'?'selected':'' ?>>New</option>
                <option value="contacted" <?= $r['status']==='contacted'?'selected':'' ?>>Contacted</option>
              </select>
            </form>
          </td>
          <td>
            <form method="post" style="display:flex;gap:6px"><?= csrf_field() ?><input type="hidden" name="action" value="notes"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <input type="text" name="notes" value="<?= e($r['notes']) ?>" placeholder="Note" style="width:120px;padding:6px 8px;font-size:.8rem">
              <button class="btn btn-light btn-sm"><i class="fas fa-save"></i></button>
            </form>
          </td>
          <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Delete this enquiry?"><i class="fas fa-trash"></i></button></form></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php else: ?><div class="empty"><i class="fas fa-inbox"></i> No enquiries found.</div><?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
