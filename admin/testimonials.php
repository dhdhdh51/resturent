<?php
$page_title = 'Testimonials';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';
    if (in_array($action, ['add','edit'], true)) {
        $name = trim($_POST['customer_name'] ?? '');
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $review = trim($_POST['review'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $imgErr = null;
        $photo = upload_image('photo', $imgErr);
        if (!$photo && trim($_POST['photo_url'] ?? '') !== '') $photo = trim($_POST['photo_url']);

        if ($name === '') {
            set_flash('error','Customer name is required.');
        } elseif ($action === 'add') {
            $pdo->prepare("INSERT INTO testimonials (customer_name,photo,rating,review,city,is_active) VALUES (:n,:p,:r,:rv,:c,1)")
                ->execute([':n'=>$name, ':p'=>$photo, ':r'=>$rating, ':rv'=>$review, ':c'=>$city]);
            set_flash('success','Testimonial added.');
        } else {
            $id = (int)$_POST['id'];
            $existing = $pdo->prepare("SELECT photo FROM testimonials WHERE id=:id");
            $existing->execute([':id'=>$id]);
            $cur = $existing->fetchColumn();
            if (!$photo) $photo = $cur;
            $pdo->prepare("UPDATE testimonials SET customer_name=:n,photo=:p,rating=:r,review=:rv,city=:c WHERE id=:id")
                ->execute([':n'=>$name, ':p'=>$photo, ':r'=>$rating, ':rv'=>$review, ':c'=>$city, ':id'=>$id]);
            set_flash('success','Testimonial updated.');
        }
    } elseif ($action === 'toggle') {
        $pdo->prepare("UPDATE testimonials SET is_active = 1 - is_active WHERE id=:id")->execute([':id'=>(int)$_POST['id']]);
        set_flash('success','Visibility updated.');
    } elseif ($action === 'delete') {
        $pdo->prepare("DELETE FROM testimonials WHERE id=:id")->execute([':id'=>(int)$_POST['id']]);
        set_flash('success','Testimonial deleted.');
    }
    redirect(SITE_URL . '/admin/testimonials.php');
}
$rows = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll();
$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
foreach ($rows as $r) { if ((int)$r['id']===$editId) $edit = $r; }
$v = function($k) use ($edit){ return $edit[$k] ?? ''; };
?>
<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2><i class="fas fa-<?= $edit?'pen':'plus' ?>"></i> <?= $edit?'Edit':'Add' ?> Testimonial</h2><?php if($edit): ?><a class="btn btn-light btn-sm" href="testimonials.php">Cancel</a><?php endif; ?></div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $edit?'edit':'add' ?>">
        <?php if($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="form-row">
          <div class="field"><label>Customer Name</label><input name="customer_name" value="<?= e($v('customer_name')) ?>" required></div>
          <div class="field"><label>City</label><input name="city" value="<?= e($v('city')) ?>"></div>
        </div>
        <div class="field"><label>Rating</label>
          <select name="rating"><?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>" <?= ((int)$v('rating')===$i || (!$edit && $i===5))?'selected':'' ?>><?= $i ?> Star<?= $i>1?'s':'' ?></option><?php endfor; ?></select>
        </div>
        <div class="field"><label>Review</label><textarea name="review"><?= e($v('review')) ?></textarea></div>
        <div class="field"><label>Photo <?php if($edit):?><span class="hint">(leave blank to keep)</span><?php endif;?></label><input type="file" name="photo" accept="image/*" data-preview="#pv"><div class="thumb-preview" id="pv"><?php if($v('photo')): ?><img src="<?= e(image_url($v('photo'))) ?>"><?php endif; ?></div></div>
        <div class="field"><label>Or Photo URL</label><input name="photo_url" placeholder="https://..."></div>
        <button class="btn btn-primary btn-block" type="submit"><i class="fas fa-save"></i> <?= $edit?'Update':'Add' ?></button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2><i class="fas fa-quote-left"></i> Testimonials (<?= count($rows) ?>)</h2></div>
    <div class="card-body">
      <?php if ($rows): ?>
      <div class="table-wrap"><table class="tbl">
        <thead><tr><th>Photo</th><th>Customer</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><img class="thumb" style="border-radius:50%" src="<?= e(image_url($r['photo'],'https://i.pravatar.cc/80')) ?>" alt=""></td>
            <td><b><?= e($r['customer_name']) ?></b><br><small style="color:var(--a-muted)"><?= e($r['city']) ?></small></td>
            <td style="color:var(--a-gold)"><?= str_repeat('★', (int)$r['rating']) ?></td>
            <td><?= $r['is_active'] ? '<span class="tag tag-green">Active</span>' : '<span class="tag tag-red">Hidden</span>' ?></td>
            <td><div class="actions">
              <a class="btn btn-light btn-sm" href="?edit=<?= (int)$r['id'] ?>"><i class="fas fa-pen"></i></a>
              <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-light btn-sm"><i class="fas fa-eye"></i></button></form>
              <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Delete this testimonial?"><i class="fas fa-trash"></i></button></form>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php else: ?><div class="empty"><i class="fas fa-quote-left"></i> No testimonials yet.</div><?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
