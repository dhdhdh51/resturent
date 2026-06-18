<?php
$page_title = 'Categories';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['category_name'] ?? '');
        $order = (int)($_POST['sort_order'] ?? 0);
        if ($name !== '') {
            $stmt = $pdo->prepare("INSERT INTO menu_categories (category_name,category_slug,sort_order,is_active) VALUES (:n,:s,:o,1)");
            $stmt->execute([':n'=>$name, ':s'=>slugify($name), ':o'=>$order]);
            set_flash('success','Category added.');
        }
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id'];
        $name = trim($_POST['category_name'] ?? '');
        $order = (int)($_POST['sort_order'] ?? 0);
        if ($id && $name !== '') {
            $pdo->prepare("UPDATE menu_categories SET category_name=:n,category_slug=:s,sort_order=:o WHERE id=:id")
                ->execute([':n'=>$name, ':s'=>slugify($name), ':o'=>$order, ':id'=>$id]);
            set_flash('success','Category updated.');
        }
    } elseif ($action === 'toggle') {
        $id = (int)$_POST['id'];
        $pdo->prepare("UPDATE menu_categories SET is_active = 1 - is_active WHERE id=:id")->execute([':id'=>$id]);
        set_flash('success','Category visibility updated.');
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare("DELETE FROM menu_categories WHERE id=:id")->execute([':id'=>$id]);
        set_flash('success','Category deleted.');
    }
    redirect(SITE_URL . '/admin/categories.php');
}

$cats = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM menu_items m WHERE m.category_id=c.id) AS item_count FROM menu_categories c ORDER BY sort_order ASC, id ASC")->fetchAll();
$editId = (int)($_GET['edit'] ?? 0);
?>
<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2><i class="fas fa-layer-group"></i> Categories (<?= count($cats) ?>)</h2></div>
    <div class="card-body">
      <?php if ($cats): ?>
      <div class="table-wrap"><table class="tbl">
        <thead><tr><th>Order</th><th>Name</th><th>Items</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($cats as $c): ?>
          <tr>
            <td><?= (int)$c['sort_order'] ?></td>
            <td><b><?= e($c['category_name']) ?></b><br><small style="color:var(--a-muted)"><?= e($c['category_slug']) ?></small></td>
            <td><?= (int)$c['item_count'] ?></td>
            <td><?= $c['is_active'] ? '<span class="tag tag-green">Active</span>' : '<span class="tag tag-red">Hidden</span>' ?></td>
            <td><div class="actions">
              <a class="btn btn-light btn-sm" href="?edit=<?= (int)$c['id'] ?>"><i class="fas fa-pen"></i></a>
              <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-light btn-sm"><i class="fas fa-eye"></i></button></form>
              <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Delete this category? Items will remain but lose this category."><i class="fas fa-trash"></i></button></form>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php else: ?><div class="empty"><i class="fas fa-layer-group"></i> No categories yet.</div><?php endif; ?>
    </div>
  </div>

  <div class="card">
    <?php
    $edit = null;
    if ($editId) { foreach ($cats as $c) { if ((int)$c['id']===$editId) $edit=$c; } }
    ?>
    <div class="card-head"><h2><i class="fas fa-<?= $edit?'pen':'plus' ?>"></i> <?= $edit?'Edit':'Add' ?> Category</h2><?php if($edit): ?><a class="btn btn-light btn-sm" href="categories.php">Cancel</a><?php endif; ?></div>
    <div class="card-body">
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $edit?'edit':'add' ?>">
        <?php if($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="field"><label>Category Name</label><input name="category_name" value="<?= e($edit['category_name'] ?? '') ?>" required></div>
        <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="<?= e($edit['sort_order'] ?? '0') ?>"></div>
        <button class="btn btn-primary btn-block" type="submit"><i class="fas fa-save"></i> <?= $edit?'Update':'Add' ?> Category</button>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
