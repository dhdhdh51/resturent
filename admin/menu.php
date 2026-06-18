<?php
$page_title = 'Menu Items';
require_once __DIR__ . '/includes/admin-header.php';

// Toggle active / delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        if (($_POST['action'] ?? '') === 'delete') {
            $pdo->prepare("DELETE FROM menu_items WHERE id=:id")->execute([':id'=>$id]);
            set_flash('success','Menu item deleted.');
        } elseif (($_POST['action'] ?? '') === 'toggle') {
            $pdo->prepare("UPDATE menu_items SET is_active = 1 - is_active WHERE id=:id")->execute([':id'=>$id]);
            set_flash('success','Item visibility updated.');
        }
    }
    redirect(SITE_URL . '/admin/menu.php');
}

$items = $pdo->query(
  "SELECT m.*, c.category_name FROM menu_items m
   LEFT JOIN menu_categories c ON c.id = m.category_id
   ORDER BY m.id DESC"
)->fetchAll();
?>
<div class="card">
  <div class="card-head">
    <h2><i class="fas fa-burger"></i> All Menu Items (<?= count($items) ?>)</h2>
    <a class="btn btn-primary btn-sm" href="<?= e(SITE_URL) ?>/admin/menu-add.php"><i class="fas fa-plus"></i> Add Item</a>
  </div>
  <div class="card-body">
    <?php if ($items): ?>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Type</th><th>Price</th><th>Best Seller</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><img class="thumb" src="<?= e(image_url($it['item_image'],'https://via.placeholder.com/80')) ?>" alt=""></td>
            <td><b><?= e($it['item_name']) ?></b></td>
            <td><?= e($it['category_name'] ?? '—') ?></td>
            <td><span class="tag <?= $it['food_type']==='veg'?'tag-veg':'tag-nonveg' ?>"><?= e(ucfirst($it['food_type'])) ?></span></td>
            <td><?= e(money($it['discount_price'] ?: $it['price'])) ?><?php if($it['discount_price']): ?> <small style="text-decoration:line-through;color:var(--a-muted)"><?= e(money($it['price'])) ?></small><?php endif; ?></td>
            <td><?= $it['is_best_seller'] ? '<span class="tag tag-gold">Yes</span>' : '<span class="tag tag-gray">No</span>' ?></td>
            <td><?= $it['is_active'] ? '<span class="tag tag-green">Visible</span>' : '<span class="tag tag-red">Hidden</span>' ?></td>
            <td><div class="actions">
              <a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/menu-edit.php?id=<?= (int)$it['id'] ?>"><i class="fas fa-pen"></i></a>
              <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$it['id'] ?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-light btn-sm" title="Show/Hide"><i class="fas fa-eye"></i></button></form>
              <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$it['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-danger btn-sm" data-confirm="Delete this menu item?"><i class="fas fa-trash"></i></button></form>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="empty"><i class="fas fa-burger"></i> No menu items yet. <a href="<?= e(SITE_URL) ?>/admin/menu-add.php">Add your first item</a>.</div>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
