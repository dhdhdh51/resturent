<?php
$page_title = 'Edit Blog Post';
require_once __DIR__ . '/includes/admin-header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id=:id");
$stmt->execute([':id'=>$id]);
$post = $stmt->fetch();
if (!$post) { set_flash('error','Post not found.'); redirect(SITE_URL.'/admin/blog-manager.php'); }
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

    if (!$errors) {
        $chk = $pdo->prepare("SELECT id FROM blog_posts WHERE slug=:s AND id != :id");
        $chk->execute([':s'=>$slug, ':id'=>$id]);
        if ($chk->fetch()) $slug .= '-' . substr(md5((string)microtime(true)),0,4);
    }

    $image = $post['featured_image'];
    $imgErr = null;
    $newImg = upload_image('featured_image', $imgErr);
    if ($imgErr) $errors[] = $imgErr;
    if ($newImg) $image = $newImg;
    elseif (trim($_POST['featured_image_url'] ?? '') !== '') $image = trim($_POST['featured_image_url']);

    if (!$errors) {
        $pub = $post['published_at'];
        if ($status === 'published' && !$pub) $pub = date('Y-m-d H:i:s');
        $up = $pdo->prepare(
          "UPDATE blog_posts SET title=:t,slug=:s,category=:c,author=:a,featured_image=:img,content=:ct,
           meta_title=:mt,meta_description=:md,meta_keywords=:mk,canonical_url=:cn,schema_json=:sc,status=:st,published_at=:pub WHERE id=:id"
        );
        $up->execute([
          ':t'=>$title, ':s'=>$slug, ':c'=>$cat, ':a'=>$author, ':img'=>$image, ':ct'=>$content,
          ':mt'=>$mTitle, ':md'=>$mDesc, ':mk'=>$mKeys, ':cn'=>$canon, ':sc'=>$schema,
          ':st'=>$status, ':pub'=>$pub, ':id'=>$id,
        ]);
        set_flash('success','Blog post updated.');
        redirect(SITE_URL . '/admin/blog-manager.php');
    }
    $post = array_merge($post, $_POST);
}
$v = function($k) use ($post){ return $post[$k] ?? ''; };
?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="alert alert-error"><?php foreach($errors as $er) echo '<div>• '.e($er).'</div>'; ?></div><?php endif; ?>
  <div class="grid-2">
    <div>
      <div class="card">
        <div class="card-head"><h2><i class="fas fa-pen-nib"></i> Post Content</h2><a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/blog-manager.php">Back</a></div>
        <div class="card-body">
          <div class="field"><label>Title</label><input name="title" value="<?= e($v('title')) ?>" required></div>
          <div class="field"><label>Slug</label><input name="slug" value="<?= e($v('slug')) ?>"></div>
          <div class="field"><label>Content <span class="hint">(HTML allowed)</span></label><textarea name="content" style="min-height:300px"><?= e($v('content')) ?></textarea></div>
        </div>
      </div>
      <div class="card">
        <div class="card-head"><h2><i class="fas fa-magnifying-glass-chart"></i> SEO</h2></div>
        <div class="card-body">
          <div class="field"><label>Meta Title</label><input name="meta_title" value="<?= e($v('meta_title')) ?>"></div>
          <div class="field"><label>Meta Description</label><textarea name="meta_description"><?= e($v('meta_description')) ?></textarea></div>
          <div class="field"><label>Meta Keywords</label><input name="meta_keywords" value="<?= e($v('meta_keywords')) ?>"></div>
          <div class="field"><label>Canonical URL</label><input name="canonical_url" value="<?= e($v('canonical_url')) ?>"></div>
          <div class="field"><label>Schema JSON-LD</label><textarea name="schema_json" style="font-family:monospace;font-size:.82rem"><?= e($v('schema_json')) ?></textarea></div>
        </div>
      </div>
    </div>
    <div>
      <div class="card">
        <div class="card-head"><h2><i class="fas fa-gear"></i> Publish</h2></div>
        <div class="card-body">
          <div class="field"><label>Status</label>
            <select name="status"><option value="published" <?= $v('status')==='published'?'selected':'' ?>>Published</option><option value="draft" <?= $v('status')==='draft'?'selected':'' ?>>Draft</option></select>
          </div>
          <div class="field"><label>Category</label><input name="category" value="<?= e($v('category')) ?>"></div>
          <div class="field"><label>Author</label><input name="author" value="<?= e($v('author')) ?>"></div>
          <button class="btn btn-primary btn-block" type="submit"><i class="fas fa-save"></i> Update Post</button>
        </div>
      </div>
      <div class="card">
        <div class="card-head"><h2><i class="fas fa-image"></i> Featured Image</h2></div>
        <div class="card-body">
          <div class="thumb-preview" id="pv" style="max-width:100%;margin-bottom:12px"><?php if($v('featured_image')): ?><img src="<?= e(image_url($v('featured_image'))) ?>"><?php endif; ?></div>
          <div class="field"><label>Change Image</label><input type="file" name="featured_image" accept="image/*" data-preview="#pv"></div>
          <div class="field"><label>Or Image URL</label><input name="featured_image_url" placeholder="https://..."></div>
        </div>
      </div>
    </div>
  </div>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
