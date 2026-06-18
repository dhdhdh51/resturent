<?php
$page_title = 'Add Offer';
require_once __DIR__ . '/includes/admin-header.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $title = trim($_POST['offer_title'] ?? '');
    $desc  = trim($_POST['offer_description'] ?? '');
    $disc  = trim($_POST['discount_text'] ?? '');
    $valid = trim($_POST['valid_till'] ?? '');
    $active = isset($_POST['is_active']) ? 1 : 0;
    if ($title === '') $errors[] = 'Offer title is required.';

    $imgErr = null;
    $image = upload_image('offer_image', $imgErr);
    if ($imgErr) $errors[] = $imgErr;
    if (!$image && trim($_POST['offer_image_url'] ?? '') !== '') $image = trim($_POST['offer_image_url']);

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO offers (offer_title,offer_description,offer_image,discount_text,valid_till,is_active) VALUES (:t,:d,:img,:dt,:v,:a)");
        $stmt->execute([':t'=>$title, ':d'=>$desc, ':img'=>$image, ':dt'=>$disc, ':v'=>($valid?:null), ':a'=>$active]);
        set_flash('success','Offer added.');
        redirect(SITE_URL . '/admin/offers.php');
    }
}
?>
<div class="card">
  <div class="card-head"><h2><i class="fas fa-plus"></i> Add Offer</h2><a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/offers.php"><i class="fas fa-arrow-left"></i> Back</a></div>
  <div class="card-body">
    <?php if ($errors): ?><div class="alert alert-error"><?php foreach($errors as $er) echo '<div>• '.e($er).'</div>'; ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="field"><label>Offer Title</label><input name="offer_title" value="<?= e($_POST['offer_title'] ?? '') ?>" required></div>
        <div class="field"><label>Discount Text <span class="hint">(e.g. "25% OFF", "BOGO")</span></label><input name="discount_text" value="<?= e($_POST['discount_text'] ?? '') ?>"></div>
      </div>
      <div class="field"><label>Description</label><textarea name="offer_description"><?= e($_POST['offer_description'] ?? '') ?></textarea></div>
      <div class="form-row">
        <div class="field"><label>Valid Till</label><input type="date" name="valid_till" value="<?= e($_POST['valid_till'] ?? '') ?>"></div>
        <div class="field"><label>Offer Image</label><input type="file" name="offer_image" accept="image/*" data-preview="#pv"><div class="thumb-preview" id="pv"></div></div>
      </div>
      <div class="field"><label>Or Image URL</label><input name="offer_image_url" value="<?= e($_POST['offer_image_url'] ?? '') ?>" placeholder="https://..."></div>
      <label class="checkbox" style="margin:8px 0 20px"><input type="checkbox" name="is_active" checked> Show on website</label><br>
      <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Save Offer</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
