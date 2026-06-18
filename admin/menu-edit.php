<?php
$page_title = 'Edit Menu Item';
require_once __DIR__ . '/includes/admin-header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id=:id");
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch();
if (!$item) { set_flash('error','Item not found.'); redirect(SITE_URL.'/admin/menu.php'); }

$categories = $pdo->query("SELECT * FROM menu_categories ORDER BY sort_order ASC, id ASC")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = trim($_POST['item_name'] ?? '');
    $cat  = (int)($_POST['category_id'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $disc = $_POST['discount_price'] !== '' ? (float)$_POST['discount_price'] : null;
    $type = ($_POST['food_type'] ?? 'veg') === 'non-veg' ? 'non-veg' : 'veg';
    $spicy = in_array($_POST['spicy_level'] ?? '', ['mild','medium','hot']) ? $_POST['spicy_level'] : 'medium';
    $best = isset($_POST['is_best_seller']) ? 1 : 0;
    $active = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '') $errors[] = 'Item name is required.';
    if ($cat <= 0) $errors[] = 'Please select a category.';

    $image = $item['item_image'];
    $imgErr = null;
    $newImg = upload_image('item_image', $imgErr);
    if ($imgErr) $errors[] = $imgErr;
    if ($newImg) $image = $newImg;
    elseif (trim($_POST['item_image_url'] ?? '') !== '') $image = trim($_POST['item_image_url']);

    if (!$errors) {
        $up = $pdo->prepare(
          "UPDATE menu_items SET category_id=:c,item_name=:n,item_slug=:s,item_image=:img,description=:d,
           price=:p,discount_price=:dp,food_type=:ft,spicy_level=:sp,is_best_seller=:bs,is_active=:ia WHERE id=:id"
        );
        $up->execute([
          ':c'=>$cat, ':n'=>$name, ':s'=>slugify($name), ':img'=>$image, ':d'=>$desc,
          ':p'=>$price, ':dp'=>$disc, ':ft'=>$type, ':sp'=>$spicy, ':bs'=>$best, ':ia'=>$active, ':id'=>$id,
        ]);
        set_flash('success','Menu item updated.');
        redirect(SITE_URL . '/admin/menu.php');
    }
    $item = array_merge($item, $_POST);
}
$val = function($k) use ($item){ return $item[$k] ?? ''; };
?>
<div class="card">
  <div class="card-head"><h2><i class="fas fa-pen"></i> Edit Menu Item</h2><a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/menu.php"><i class="fas fa-arrow-left"></i> Back</a></div>
  <div class="card-body">
    <?php if ($errors): ?><div class="alert alert-error"><?php foreach($errors as $er) echo '<div>• '.e($er).'</div>'; ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="field"><label>Item Name</label><input name="item_name" value="<?= e($val('item_name')) ?>" required></div>
        <div class="field"><label>Category</label>
          <select name="category_id" required>
            <option value="">Select category</option>
            <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ($val('category_id')==$c['id'])?'selected':'' ?>><?= e($c['category_name']) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="field"><label>Description</label><textarea name="description"><?= e($val('description')) ?></textarea></div>
      <div class="form-row-3">
        <div class="field"><label>Price</label><input type="number" step="0.01" name="price" value="<?= e($val('price')) ?>" required></div>
        <div class="field"><label>Discount Price</label><input type="number" step="0.01" name="discount_price" value="<?= e($val('discount_price')) ?>"></div>
        <div class="field"><label>Spicy Level</label>
          <select name="spicy_level">
            <?php foreach(['mild','medium','hot'] as $sp): ?><option value="<?= $sp ?>" <?= ($val('spicy_level')==$sp)?'selected':'' ?>><?= ucfirst($sp) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="field"><label>Food Type</label>
          <select name="food_type">
            <option value="veg" <?= ($val('food_type')==='veg')?'selected':'' ?>>Veg</option>
            <option value="non-veg" <?= ($val('food_type')==='non-veg')?'selected':'' ?>>Non-Veg</option>
          </select>
        </div>
        <div class="field"><label>Image Upload <span class="hint">(leave blank to keep current)</span></label>
          <input type="file" name="item_image" accept="image/*" data-preview="#pv_item">
          <div class="thumb-preview" id="pv_item"><?php if($val('item_image')): ?><img src="<?= e(image_url($val('item_image'))) ?>"><?php endif; ?></div>
        </div>
      </div>
      <div class="field"><label>Or Image URL</label><input name="item_image_url" value="" placeholder="https://... (overrides current if set)"></div>
      <div style="display:flex;gap:24px;margin:14px 0 20px">
        <label class="checkbox"><input type="checkbox" name="is_best_seller" <?= $val('is_best_seller')?'checked':'' ?>> Best Seller</label>
        <label class="checkbox"><input type="checkbox" name="is_active" <?= $val('is_active')?'checked':'' ?>> Visible on website</label>
      </div>
      <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Update Item</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
