<?php
$page_title = 'Blog Manager';
require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        if (($_POST['action'] ?? '') === 'delete') {
            $pdo->prepare("DELETE FROM blog_posts WHERE id=:id")->execute([':id'=>$id]);
            set_flash('success','Post deleted.');
        } elseif (($_POST['action'] ?? '') === 'toggle') {
            $pdo->prepare("UPDATE blog_posts SET status = IF(status='published','draft','published'), published_at = COALESCE(published_at, NOW()) WHERE id=:id")->execute([':id'=>$id]);
            set_flash('success','Post status updated.');
        }
    }
    redirect(SITE_URL . '/admin/blog-manager.php');
}
$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY id DESC")->fetchAll();
?>
<div class="card">
  <div class="card-head"><h2><i class="fas fa-newspaper"></i> Blog Posts (<?= count($posts) ?>)</h2>
    <a class="btn btn-primary btn-sm" href="<?= e(SITE_URL) ?>/admin/blog-add.php"><i class="fas fa-plus"></i> New Post</a>
  </div>
  <div class="card-body">
    <?php if ($posts): ?>
    <div class="table-wrap"><table class="tbl">
      <thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($posts as $p): ?>
        <tr>
          <td><img class="thumb" src="<?= e(image_url($p['featured_image'],'https://via.placeholder.com/80')) ?>" alt=""></td>
          <td><b><?= e($p['title']) ?></b><br><small style="color:var(--a-muted)">/<?= e($p['slug']) ?></small></td>
          <td><?= e($p['category'] ?: '—') ?></td>
          <td><?= e($p['author'] ?: '—') ?></td>
          <td><?= $p['status']==='published' ? '<span class="tag tag-green">Published</span>' : '<span class="tag tag-gray">Draft</span>' ?></td>
          <td><div class="actions">
            <a class="btn btn-light btn-sm" target="_blank" href="<?= e(SITE_URL) ?>/post.php?slug=<?= e(urlencode($p['slug'])) ?>"><i class="fas fa-eye"></i></a>
            <a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/blog-edit.php?id=<?= (int)$p['id'] ?>"><i class="fas fa-pen"></i></a>
            <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-light btn-sm" title="Toggle publish"><i class="fas fa-toggle-on"></i></button></form>
            <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Delete this post?"><i class="fas fa-trash"></i></button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php else: ?><div class="empty"><i class="fas fa-newspaper"></i> No blog posts yet.</div><?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
