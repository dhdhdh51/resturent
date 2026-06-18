<?php
require_once __DIR__ . '/../config.php';
require_admin();

// ---- CSV export (before any HTML output) ----
if (($_GET['export'] ?? '') === 'csv') {
    $rows = $pdo->query("SELECT * FROM table_bookings ORDER BY id DESC")->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="bookings_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Name','Phone','WhatsApp','Email','Guests','Date','Time','Special Request','Status','Notes','Created']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'],$r['name'],$r['phone'],$r['whatsapp'],$r['email'],$r['guests'],$r['booking_date'],$r['booking_time'],$r['special_request'],$r['status'],$r['notes'],$r['created_at']]);
    }
    fclose($out);
    exit;
}

$page_title = 'Table Bookings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id > 0) {
        if ($action === 'status') {
            $st = in_array($_POST['status'] ?? '', ['new','confirmed','contacted','cancelled'], true) ? $_POST['status'] : 'new';
            $pdo->prepare("UPDATE table_bookings SET status=:s WHERE id=:id")->execute([':s'=>$st, ':id'=>$id]);
            set_flash('success','Booking status updated.');
        } elseif ($action === 'notes') {
            $pdo->prepare("UPDATE table_bookings SET notes=:n WHERE id=:id")->execute([':n'=>trim($_POST['notes'] ?? ''), ':id'=>$id]);
            set_flash('success','Note saved.');
        } elseif ($action === 'delete') {
            $pdo->prepare("DELETE FROM table_bookings WHERE id=:id")->execute([':id'=>$id]);
            set_flash('success','Booking deleted.');
        }
    }
    redirect(SITE_URL . '/admin/bookings.php');
}

// Filters
$where = []; $params = [];
$search = trim($_GET['q'] ?? '');
$fdate = trim($_GET['date'] ?? '');
$fstatus = trim($_GET['status'] ?? '');
if ($search !== '') { $where[] = "(name LIKE :q OR phone LIKE :q OR email LIKE :q)"; $params[':q'] = "%$search%"; }
if ($fdate !== '') { $where[] = "booking_date = :d"; $params[':d'] = $fdate; }
if ($fstatus !== '') { $where[] = "status = :st"; $params[':st'] = $fstatus; }
$sql = "SELECT * FROM table_bookings" . ($where ? " WHERE " . implode(' AND ', $where) : "") . " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

require_once __DIR__ . '/includes/admin-header.php';

function status_select(int $id, string $current): string {
    $opts = ['new'=>'New','confirmed'=>'Confirmed','contacted'=>'Contacted','cancelled'=>'Cancelled'];
    $h = '<form method="post" style="display:inline">' . csrf_field()
       . '<input type="hidden" name="id" value="'.$id.'"><input type="hidden" name="action" value="status">'
       . '<select name="status" onchange="this.form.submit()" class="tag" style="border:1px solid var(--a-line);padding:5px 8px;border-radius:8px;font-weight:700">';
    foreach ($opts as $k=>$lbl) $h .= '<option value="'.$k.'"'.($k===$current?' selected':'').'>'.$lbl.'</option>';
    return $h . '</select></form>';
}
?>
<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-calendar-check"></i> Table Bookings (<?= count($bookings) ?>)</h2>
    <a class="btn btn-success btn-sm" href="?export=csv"><i class="fas fa-file-csv"></i> Export CSV</a>
  </div>
  <div class="card-body">
    <form method="get" class="toolbar" style="margin-bottom:18px">
      <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search name / phone / email">
      <input type="date" name="date" value="<?= e($fdate) ?>">
      <select name="status">
        <option value="">All Status</option>
        <?php foreach (['new','confirmed','contacted','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $fstatus===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
      </select>
      <button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
      <a class="btn btn-light btn-sm" href="bookings.php">Reset</a>
    </form>

    <?php if ($bookings): ?>
    <div class="table-wrap"><table class="tbl">
      <thead><tr><th>Customer</th><th>Guests</th><th>Date / Time</th><th>Request</th><th>Status</th><th>Notes</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($bookings as $b): ?>
        <tr>
          <td><b><?= e($b['name']) ?></b><br>
            <small style="color:var(--a-muted)"><i class="fas fa-phone"></i> <?= e($b['phone']) ?></small>
            <?php if($b['whatsapp']): ?><br><a style="font-size:.78rem;color:#18a558" target="_blank" href="<?= e(whatsapp_link($b['whatsapp'],'Hi '.$b['name'].', regarding your table booking')) ?>"><i class="fab fa-whatsapp"></i> WhatsApp</a><?php endif; ?>
            <?php if($b['email']): ?><br><small style="color:var(--a-muted)"><?= e($b['email']) ?></small><?php endif; ?>
          </td>
          <td><?= (int)$b['guests'] ?></td>
          <td><?= e(date('d M Y', strtotime($b['booking_date']))) ?><br><small style="color:var(--a-muted)"><?= e($b['booking_time']) ?></small></td>
          <td style="max-width:180px;font-size:.82rem"><?= e($b['special_request'] ?: '—') ?></td>
          <td><?= status_select((int)$b['id'], $b['status']) ?></td>
          <td>
            <form method="post" style="display:flex;gap:6px">
              <?= csrf_field() ?><input type="hidden" name="action" value="notes"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
              <input type="text" name="notes" value="<?= e($b['notes']) ?>" placeholder="Add note" style="width:130px;padding:6px 8px;font-size:.8rem">
              <button class="btn btn-light btn-sm"><i class="fas fa-save"></i></button>
            </form>
          </td>
          <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Delete this booking?"><i class="fas fa-trash"></i></button></form></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php else: ?><div class="empty"><i class="fas fa-calendar"></i> No bookings found.</div><?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
