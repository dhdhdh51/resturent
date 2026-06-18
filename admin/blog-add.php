<?php
$page_title = 'Add Blog Post';
require_once __DIR__ . '/includes/admin-header.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $title = trim($_POST['title'] ?? '');
    $slug  = slugify(trim($_POST['slug'] ?? '') ?: $title);
    $cat   = trim($_POST['category'] ?? '');
    $author= trim($_POST['author'] ?? '');
    $content = $_POST['content'] ?? '';
    $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
    $mTitle = trim($_POST['meta_title'] ?? '');
    $mDesc  = trim($_POST['meta_description'] ?? '');
    $mKeys  = trim($_POST['meta_keywords'] ?? '');
    $canon  = trim($_POST['canonical_url'] ?? '');
    $schema = trim($_POST['schema_json'] ?? '');

    if ($title === '') $errors[] = 'Title is required.';

    // unique slug
    if (!$errors) {
        $chk = $pdo->prepare("SELECT id FROM blog_posts WHERE slug=:s");
        $chk->execute([':s'=>$slug]);
        if ($chk->fetch()) $slug .= '-' . substr(md5((string)microtime(true)),0,4);
    }

    $imgErr = null;
    $image = upload_image('featured_image', $imgErr);
    if ($imgErr) $errors[] = $imgErr;
    if (!$image && trim($_POST['featured_image_url'] ?? '') !== '') $image = trim($_POST['featured_image_url']);

    if (!$errors) {
        $stmt = $pdo->prepare(
          "INSERT INTO blog_posts (title,slug,category,author,featured_image,content,meta_title,meta_description,meta_keywords,canonical_url,schema_json,status,published_at)
           VALUES (:t,:s,:c,:a,:img,:ct,:mt,:md,:mk,:cn,:sc,:st,:pub)"
        );
        $stmt->execute([
          ':t'=>$title, ':s'=>$slug, ':c'=>$cat, ':a'=>$author, ':img'=>$image, ':ct'=>$content,
          ':mt'=>$mTitle, ':md'=>$mDesc, ':mk'=>$mKeys, ':cn'=>$canon, ':sc'=>$schema,
          ':st'=>$status, ':pub'=>($status==='published'?date('Y-m-d H:i:s'):null),
        ]);
        set_flash('success','Blog post created.');
        redirect(SITE_URL . '/admin/blog-manager.php');
    }
}
$old = function($k) { return $_POST[$k] ?? ''; };
?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="alert alert-error"><?php foreach($errors as $er) echo '<div>• '.e($er).'</div>'; ?></div><?php endif; ?>
  <div class="grid-2">
    <div>
      <div class="card">
        <div class="card-head"><h2><i class="fas fa-pen-nib"></i> Post Content</h2><a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/blog-manager.php">Back</a></div>
        <div class="card-body">
          <div class="field"><label>Title</label><input id="postTitle" name="title" data-slug-source="#postSlug" value="<?= e($old('title')) ?>" required></div>
          <div class="field"><label>Slug</label><input id="postSlug" name="slug" value="<?= e($old('slug')) ?>" placeholder="auto-generated from title"></div>
          <div class="field"><label>Content <span class="hint">(HTML allowed)</span></label><textarea name="content" style="min-height:300px"><?= e($old('content')) ?></textarea></div>
        </div>
      </div>
      <div class="card">
        <div class="card-head"><h2><i class="fas fa-magnifying-glass-chart"></i> SEO</h2></div>
        <div class="card-body">
          <div class="field"><label>Meta Title</label><input name="meta_title" value="<?= e($old('meta_title')) ?>"></div>
          <div class="field"><label>Meta Description</label><textarea name="meta_description"><?= e($old('meta_description')) ?></textarea></div>
          <div class="field"><label>Meta Keywords</label><input name="meta_keywords" value="<?= e($old('meta_keywords')) ?>"></div>
          <div class="field"><label>Canonical URL</label><input name="canonical_url" value="<?= e($old('canonical_url')) ?>" placeholder="auto if blank"></div>
          <div class="field"><label>Schema JSON-LD</label><textarea name="schema_json" style="font-family:monospace;font-size:.82rem"><?= e($old('schema_json')) ?></textarea></div>
        </div>
      </div>
    </div>
    <div>
      <div class="card">
        <div class="card-head"><h2><i class="fas fa-gear"></i> Publish</h2></div>
        <div class="card-body">
          <div class="field"><label>Status</label>
            <select name="status"><option value="published">Published</option><option value="draft" <?= $old('status')==='draft'?'selected':'' ?>>Draft</option></select>
          </div>
          <div class="field"><label>Category</label><input name="category" value="<?= e($old('category')) ?>" placeholder="e.g. Recipes"></div>
          <div class="field"><label>Author</label><input name="author" value="<?= e($old('author') ?: ($_SESSION['admin_username'] ?? 'Admin')) ?>"></div>
          <button class="btn btn-primary btn-block" type="submit"><i class="fas fa-save"></i> Save Post</button>
        </div>
      </div>
      <div class="card">
        <div class="card-head"><h2><i class="fas fa-image"></i> Featured Image</h2></div>
        <div class="card-body">
          <div class="field"><input type="file" name="featured_image" accept="image/*" data-preview="#pv"><div class="thumb-preview" id="pv" style="max-width:100%"></div></div>
          <div class="field"><label>Or Image URL</label><input name="featured_image_url" value="<?= e($old('featured_image_url')) ?>" placeholder="https://..."></div>
        </div>
      </div>
    </div>
  </div>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
