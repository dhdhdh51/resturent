<?php
$page_title = 'SEO Manager';
require_once __DIR__ . '/includes/admin-header.php';

// Ensure all standard pages exist as rows
$pages = [
    'home'=>'Home','about'=>'About','menu'=>'Menu','offers'=>'Offers','gallery'=>'Gallery',
    'book-table'=>'Book Table','blog'=>'Blog','contact'=>'Contact',
];
foreach ($pages as $key=>$name) {
    $chk = $pdo->prepare("SELECT id FROM seo_settings WHERE page_key=:k");
    $chk->execute([':k'=>$key]);
    if (!$chk->fetch()) {
        $ins = $pdo->prepare("INSERT INTO seo_settings (page_key,page_name,robots_meta) VALUES (:k,:n,'index, follow')");
        $ins->execute([':k'=>$key, ':n'=>$name]);
    }
}

$fields = ['meta_title','meta_description','meta_keywords','slug','canonical_url','robots_meta',
           'og_title','og_description','og_image','twitter_title','twitter_description','twitter_image',
           'schema_json','focus_keyword','custom_header_scripts','custom_footer_scripts'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $pk = $_POST['page_key'] ?? '';
    if ($pk !== '') {
        $set = [];
        $params = [':pk'=>$pk];
        foreach ($fields as $f) {
            $set[] = "$f = :$f";
            $params[":$f"] = trim($_POST[$f] ?? '');
        }
        $sql = "UPDATE seo_settings SET " . implode(', ', $set) . " WHERE page_key = :pk";
        $pdo->prepare($sql)->execute($params);
        set_flash('success', 'SEO settings updated for "' . $pk . '".');
    }
    redirect(SITE_URL . '/admin/seo-manager.php?page=' . urlencode($pk));
}

$selected = $_GET['page'] ?? 'home';
$stmt = $pdo->prepare("SELECT * FROM seo_settings WHERE page_key = :k LIMIT 1");
$stmt->execute([':k'=>$selected]);
$row = $stmt->fetch() ?: [];

$allRows = $pdo->query("SELECT page_key, page_name FROM seo_settings ORDER BY id ASC")->fetchAll();
$v = function($k) use ($row){ return $row[$k] ?? ''; };
?>
<div class="card">
  <div class="card-head"><h2><i class="fas fa-magnifying-glass-chart"></i> Page SEO</h2></div>
  <div class="card-body">
    <div class="tabs">
      <?php foreach ($allRows as $r): ?>
        <a href="?page=<?= e(urlencode($r['page_key'])) ?>" class="<?= $r['page_key']===$selected?'active':'' ?>"><?= e($r['page_name']) ?></a>
      <?php endforeach; ?>
    </div>

    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="page_key" value="<?= e($selected) ?>">

      <div class="form-row">
        <div class="field"><label>Meta Title</label><input name="meta_title" value="<?= e($v('meta_title')) ?>"></div>
        <div class="field"><label>Focus Keyword</label><input name="focus_keyword" value="<?= e($v('focus_keyword')) ?>"></div>
      </div>
      <div class="field"><label>Meta Description</label><textarea name="meta_description"><?= e($v('meta_description')) ?></textarea></div>
      <div class="field"><label>Meta Keywords</label><input name="meta_keywords" value="<?= e($v('meta_keywords')) ?>"></div>
      <div class="form-row-3">
        <div class="field"><label>SEO Slug</label><input name="slug" value="<?= e($v('slug')) ?>"></div>
        <div class="field"><label>Canonical URL</label><input name="canonical_url" value="<?= e($v('canonical_url')) ?>" placeholder="auto if blank"></div>
        <div class="field"><label>Robots Meta</label>
          <select name="robots_meta">
            <?php foreach (['index, follow','noindex, follow','index, nofollow','noindex, nofollow'] as $opt): ?>
              <option value="<?= e($opt) ?>" <?= $v('robots_meta')===$opt?'selected':'' ?>><?= e($opt) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="card-head" style="padding:14px 0;border-bottom:1px solid var(--a-line)"><h2 style="font-size:.95rem"><i class="fab fa-facebook"></i> Open Graph</h2></div>
      <div class="form-row">
        <div class="field"><label>OG Title</label><input name="og_title" value="<?= e($v('og_title')) ?>"></div>
        <div class="field"><label>OG Image URL</label><input name="og_image" value="<?= e($v('og_image')) ?>"></div>
      </div>
      <div class="field"><label>OG Description</label><textarea name="og_description"><?= e($v('og_description')) ?></textarea></div>

      <div class="card-head" style="padding:14px 0;border-bottom:1px solid var(--a-line)"><h2 style="font-size:.95rem"><i class="fab fa-x-twitter"></i> Twitter Card</h2></div>
      <div class="form-row">
        <div class="field"><label>Twitter Title</label><input name="twitter_title" value="<?= e($v('twitter_title')) ?>"></div>
        <div class="field"><label>Twitter Image URL</label><input name="twitter_image" value="<?= e($v('twitter_image')) ?>"></div>
      </div>
      <div class="field"><label>Twitter Description</label><textarea name="twitter_description"><?= e($v('twitter_description')) ?></textarea></div>

      <div class="card-head" style="padding:14px 0;border-bottom:1px solid var(--a-line)"><h2 style="font-size:.95rem"><i class="fas fa-code"></i> Advanced</h2></div>
      <div class="field"><label>Schema JSON-LD <span class="hint">(leave blank to use default Restaurant schema)</span></label><textarea name="schema_json" style="font-family:monospace;font-size:.82rem"><?= e($v('schema_json')) ?></textarea></div>
      <div class="form-row">
        <div class="field"><label>Custom Header Scripts</label><textarea name="custom_header_scripts" style="font-family:monospace;font-size:.82rem"><?= e($v('custom_header_scripts')) ?></textarea></div>
        <div class="field"><label>Custom Footer Scripts</label><textarea name="custom_footer_scripts" style="font-family:monospace;font-size:.82rem"><?= e($v('custom_footer_scripts')) ?></textarea></div>
      </div>

      <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Save SEO for "<?= e($selected) ?>"</button>
    </form>
  </div>
</div>

<div class="alert alert-info"><i class="fas fa-info-circle"></i> Blog post SEO (meta title, description, slug, schema) is managed individually inside each post under the <b>Blog</b> section.</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
