<?php
$page_title = 'Offers';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        if (($_POST['action'] ?? '') === 'delete') {
            $pdo->prepare("DELETE FROM offers WHERE id=:id")->execute([':id'=>$id]);
            set_flash('success','Offer deleted.');
        } elseif (($_POST['action'] ?? '') === 'toggle') {
            $pdo->prepare("UPDATE offers SET is_active = 1 - is_active WHERE id=:id")->execute([':id'=>$id]);
            set_flash('success','Offer visibility updated.');
        }
    }
    redirect(SITE_URL . '/admin/offers.php');
}
$offers = $pdo->query("SELECT * FROM offers ORDER BY id DESC")->fetchAll();
?>
<div class="card">
  <div class="card-head"><h2><i class="fas fa-tags"></i> Offers (<?= count($offers) ?>)</h2>
    <a class="btn btn-primary btn-sm" href="<?= e(SITE_URL) ?>/admin/offer-add.php"><i class="fas fa-plus"></i> Add Offer</a>
  </div>
  <div class="card-body">
    <?php if ($offers): ?>
    <div class="table-wrap"><table class="tbl">
      <thead><tr><th>Image</th><th>Title</th><th>Discount</th><th>Valid Till</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($offers as $o): ?>
        <tr>
          <td><img class="thumb" src="<?= e(image_url($o['offer_image'],'https://via.placeholder.com/80')) ?>" alt=""></td>
          <td><b><?= e($o['offer_title']) ?></b></td>
          <td><?= e($o['discount_text']) ?></td>
          <td><?= $o['valid_till'] ? e(date('d M Y', strtotime($o['valid_till']))) : '—' ?></td>
          <td><?= $o['is_active'] ? '<span class="tag tag-green">Active</span>' : '<span class="tag tag-red">Hidden</span>' ?></td>
          <td><div class="actions">
            <a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/offer-edit.php?id=<?= (int)$o['id'] ?>"><i class="fas fa-pen"></i></a>
            <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><button class="btn btn-light btn-sm"><i class="fas fa-eye"></i></button></form>
            <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$o['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Delete this offer?"><i class="fas fa-trash"></i></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php else: ?><div class="empty"><i class="fas fa-tags"></i> No offers yet.</div><?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
