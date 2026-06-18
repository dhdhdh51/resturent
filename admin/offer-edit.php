<?php
$page_title = 'Edit Offer';
require_once __DIR__ . '/includes/admin-header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM offers WHERE id=:id");
$stmt->execute([':id'=>$id]);
$offer = $stmt->fetch();
if (!$offer) { set_flash('error','Offer not found.'); redirect(SITE_URL.'/admin/offers.php'); }
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $title = trim($_POST['offer_title'] ?? '');
    $desc  = trim($_POST['offer_description'] ?? '');
    $disc  = trim($_POST['discount_text'] ?? '');
    $valid = trim($_POST['valid_till'] ?? '');
    $active = isset($_POST['is_active']) ? 1 : 0;
    if ($title === '') $errors[] = 'Offer title is required.';

    $image = $offer['offer_image'];
    $imgErr = null;
    $newImg = upload_image('offer_image', $imgErr);
    if ($imgErr) $errors[] = $imgErr;
    if ($newImg) $image = $newImg;
    elseif (trim($_POST['offer_image_url'] ?? '') !== '') $image = trim($_POST['offer_image_url']);

    if (!$errors) {
        $up = $pdo->prepare("UPDATE offers SET offer_title=:t,offer_description=:d,offer_image=:img,discount_text=:dt,valid_till=:v,is_active=:a WHERE id=:id");
        $up->execute([':t'=>$title, ':d'=>$desc, ':img'=>$image, ':dt'=>$disc, ':v'=>($valid?:null), ':a'=>$active, ':id'=>$id]);
        set_flash('success','Offer updated.');
        redirect(SITE_URL . '/admin/offers.php');
    }
    $offer = array_merge($offer, $_POST);
}
$v = function($k) use ($offer){ return $offer[$k] ?? ''; };
?>
<div class="card">
  <div class="card-head"><h2><i class="fas fa-pen"></i> Edit Offer</h2><a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/offers.php"><i class="fas fa-arrow-left"></i> Back</a></div>
  <div class="card-body">
    <?php if ($errors): ?><div class="alert alert-error"><?php foreach($errors as $er) echo '<div>• '.e($er).'</div>'; ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="field"><label>Offer Title</label><input name="offer_title" value="<?= e($v('offer_title')) ?>" required></div>
        <div class="field"><label>Discount Text</label><input name="discount_text" value="<?= e($v('discount_text')) ?>"></div>
      </div>
      <div class="field"><label>Description</label><textarea name="offer_description"><?= e($v('offer_description')) ?></textarea></div>
      <div class="form-row">
        <div class="field"><label>Valid Till</label><input type="date" name="valid_till" value="<?= e($v('valid_till')) ?>"></div>
        <div class="field"><label>Offer Image <span class="hint">(leave blank to keep)</span></label><input type="file" name="offer_image" accept="image/*" data-preview="#pv"><div class="thumb-preview" id="pv"><?php if($v('offer_image')): ?><img src="<?= e(image_url($v('offer_image'))) ?>"><?php endif; ?></div></div>
      </div>
      <div class="field"><label>Or Image URL</label><input name="offer_image_url" value="" placeholder="https://..."></div>
      <label class="checkbox" style="margin:8px 0 20px"><input type="checkbox" name="is_active" <?= $v('is_active')?'checked':'' ?>> Show on website</label><br>
      <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Update Offer</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
