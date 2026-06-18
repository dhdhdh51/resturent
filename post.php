<?php
require_once __DIR__ . '/config.php';
$site_name = setting('restaurant_name', 'Our Restaurant');

$slug = trim($_GET['slug'] ?? '');
$post = null;
if ($slug !== '') {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = :s AND status = 'published' LIMIT 1");
    $stmt->execute([':s' => $slug]);
    $post = $stmt->fetch();
}

if (!$post) {
    http_response_code(404);
    $page_key = 'blog';
    include __DIR__ . '/header.php';
    echo '<section class="section" style="padding-top:160px;text-align:center"><div class="container">'
       . '<h1>Post Not Found</h1><p style="color:var(--c-muted);margin:14px 0 24px">The article you are looking for does not exist.</p>'
       . '<a href="' . e(SITE_URL) . '/blog.php" class="btn btn-primary">Back to Blog</a></div></section>';
    include __DIR__ . '/footer.php';
    exit;
}

// Build dynamic SEO override
$img = image_url($post['featured_image'], '');
$seo_override = [
  'meta_title'       => $post['meta_title'] ?: $post['title'],
  'meta_description' => $post['meta_description'] ?: excerpt(strip_tags($post['content']), 28),
  'meta_keywords'    => $post['meta_keywords'] ?? '',
  'canonical_url'    => $post['canonical_url'] ?: (SITE_URL . '/post.php?slug=' . urlencode($post['slug'])),
  'robots_meta'      => 'index, follow',
  'og_title'         => $post['meta_title'] ?: $post['title'],
  'og_description'   => $post['meta_description'] ?: excerpt(strip_tags($post['content']), 28),
  'og_image'         => $post['featured_image'] ?? '',
  'schema_json'      => $post['schema_json'] ?? '',
];
$page_key = 'blog';

// Related posts (same category)
$rel = $pdo->prepare("SELECT * FROM blog_posts WHERE status='published' AND id != :id AND (category = :cat OR :cat = '') ORDER BY RAND() LIMIT 3");
$rel->execute([':id' => $post['id'], ':cat' => $post['category'] ?? '']);
$related = $rel->fetchAll();

$date = $post['published_at'] ?: $post['created_at'];
include __DIR__ . '/header.php';
?>
<section class="page-banner" style="background:var(--c-primary)">
  <div class="container">
    <h1 style="max-width:840px;margin:0 auto"><?= e($post['title']) ?></h1>
    <div class="breadcrumb"><a href="<?= e(SITE_URL) ?>/index.php">Home</a> / <a href="<?= e(SITE_URL) ?>/blog.php">Blog</a> / <span><?= e(excerpt($post['title'],6)) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <article class="post-content">
      <div class="post-meta" style="justify-content:center;margin-bottom:20px">
        <?php if ($post['category']): ?><span class="cat"><?= e($post['category']) ?></span><?php endif; ?>
        <span><i class="far fa-user"></i> <?= e($post['author'] ?: 'Admin') ?></span>
        <span><i class="far fa-calendar"></i> <?= e(date('d M Y', strtotime($date))) ?></span>
      </div>
      <?php if ($img): ?><div class="hero-img"><img src="<?= e($img) ?>" alt="<?= e($post['title']) ?>"></div><?php endif; ?>
      <div class="body"><?= $post['content'] /* trusted admin HTML */ ?></div>

      <div style="margin-top:34px;padding-top:26px;border-top:1px solid var(--c-line);display:flex;gap:12px;flex-wrap:wrap;align-items:center">
        <strong>Share:</strong>
        <a class="btn btn-sm btn-dark" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($seo_override['canonical_url']) ?>"><i class="fab fa-facebook-f"></i> Facebook</a>
        <a class="btn btn-sm btn-wa" target="_blank" rel="noopener" href="<?= e(whatsapp_link(setting('whatsapp_number'), $post['title'] . ' ' . $seo_override['canonical_url'])) ?>"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        <a class="btn btn-sm btn-dark" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?text=<?= urlencode($post['title']) ?>&url=<?= urlencode($seo_override['canonical_url']) ?>"><i class="fab fa-x-twitter"></i> Twitter</a>
      </div>
    </article>
  </div>
</section>

<?php if ($related): ?>
<section class="section section--cream">
  <div class="container">
    <div class="sec-head reveal"><span class="eyebrow">Keep Reading</span><h2>Related Posts</h2></div>
    <div class="blog-grid">
      <?php foreach ($related as $p):
        $rimg = image_url($p['featured_image'], 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80');
        $rurl = SITE_URL . '/post.php?slug=' . urlencode($p['slug']);
      ?>
      <article class="post-card reveal">
        <a href="<?= e($rurl) ?>" class="post-media"><img src="<?= e($rimg) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></a>
        <div class="post-body">
          <div class="post-meta"><?php if($p['category']):?><span class="cat"><?= e($p['category']) ?></span><?php endif;?></div>
          <h3><a href="<?= e($rurl) ?>"><?= e($p['title']) ?></a></h3>
          <a href="<?= e($rurl) ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
