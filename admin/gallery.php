<?php
$page_title = 'Gallery';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $cat   = trim($_POST['category'] ?? '');
        $imgErr = null;
        $image = upload_image('image', $imgErr);
        if (!$image && trim($_POST['image_url'] ?? '') !== '') $image = trim($_POST['image_url']);
        if ($imgErr) set_flash('error', $imgErr);
        elseif (!$image) set_flash('error','Please upload an image or provide an image URL.');
        else {
            $pdo->prepare("INSERT INTO gallery (title,image,category,is_active) VALUES (:t,:i,:c,1)")
                ->execute([':t'=>$title, ':i'=>$image, ':c'=>$cat]);
            set_flash('success','Image added to gallery.');
        }
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id'];
        $title = trim($_POST['title'] ?? '');
        $cat   = trim($_POST['category'] ?? '');
        $pdo->prepare("UPDATE gallery SET title=:t,category=:c WHERE id=:id")->execute([':t'=>$title, ':c'=>$cat, ':id'=>$id]);
        set_flash('success','Image updated.');
    } elseif ($action === 'toggle') {
        $pdo->prepare("UPDATE gallery SET is_active = 1 - is_active WHERE id=:id")->execute([':id'=>(int)$_POST['id']]);
        set_flash('success','Image visibility updated.');
    } elseif ($action === 'delete') {
        $pdo->prepare("DELETE FROM gallery WHERE id=:id")->execute([':id'=>(int)$_POST['id']]);
        set_flash('success','Image deleted.');
    }
    redirect(SITE_URL . '/admin/gallery.php');
}
$images = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();
$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
foreach ($images as $g) { if ((int)$g['id']===$editId) $edit = $g; }
?>
<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2><i class="fas fa-<?= $edit?'pen':'plus' ?>"></i> <?= $edit?'Edit':'Add' ?> Image</h2><?php if($edit): ?><a class="btn btn-light btn-sm" href="gallery.php">Cancel</a><?php endif; ?></div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $edit?'edit':'add' ?>">
        <?php if($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="field"><label>Title</label><input name="title" value="<?= e($edit['title'] ?? '') ?>"></div>
        <div class="field"><label>Category <span class="hint">(e.g. Food, Ambience)</span></label><input name="category" value="<?= e($edit['category'] ?? '') ?>"></div>
        <?php if (!$edit): ?>
        <div class="field"><label>Image Upload</label><input type="file" name="image" accept="image/*" data-preview="#pv"><div class="thumb-preview" id="pv"></div></div>
        <div class="field"><label>Or Image URL</label><input name="image_url" placeholder="https://..."></div>
        <?php else: ?>
        <div class="thumb-preview" style="max-width:200px;margin-bottom:14px"><img src="<?= e(image_url($edit['image'])) ?>"></div>
        <p class="hint" style="margin-bottom:14px">To change the image, delete and re-add it.</p>
        <?php endif; ?>
        <button class="btn btn-primary btn-block" type="submit"><i class="fas fa-save"></i> <?= $edit?'Update':'Add Image' ?></button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2><i class="fas fa-images"></i> Gallery (<?= count($images) ?>)</h2></div>
    <div class="card-body">
      <?php if ($images): ?>
      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px">
        <?php foreach ($images as $g): ?>
        <div style="border:1px solid var(--a-line);border-radius:12px;overflow:hidden">
          <img src="<?= e(image_url($g['image'])) ?>" style="height:120px;width:100%;object-fit:cover" alt="">
          <div style="padding:10px">
            <b style="font-size:.85rem"><?= e($g['title'] ?: 'Untitled') ?></b>
            <div style="font-size:.74rem;color:var(--a-muted);margin-bottom:8px"><?= e($g['category'] ?: '—') ?> · <?= $g['is_active']?'Visible':'Hidden' ?></div>
            <div class="actions">
              <a class="btn btn-light btn-sm" href="?edit=<?= (int)$g['id'] ?>"><i class="fas fa-pen"></i></a>
              <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><button class="btn btn-light btn-sm"><i class="fas fa-eye"></i></button></form>
              <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Delete this image?"><i class="fas fa-trash"></i></button></form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?><div class="empty"><i class="fas fa-images"></i> No images yet.</div><?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
