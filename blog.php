<?php
$page_key = 'blog';
require_once __DIR__ . '/config.php';
$posts = $pdo->query("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY COALESCE(published_at, created_at) DESC")->fetchAll();
include __DIR__ . '/header.php';
?>
<section class="page-banner" style="background-image:url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h1>Our Blog</h1>
    <div class="breadcrumb"><a href="<?= e(SITE_URL) ?>/index.php">Home</a> / <span>Blog</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Latest Articles</span>
      <h2>Food Stories, Recipes &amp; Tips</h2>
    </div>
    <?php if ($posts): ?>
    <div class="blog-grid">
      <?php foreach ($posts as $p):
        $img = image_url($p['featured_image'], 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80');
        $date = $p['published_at'] ?: $p['created_at'];
        $url = SITE_URL . '/post.php?slug=' . urlencode($p['slug']);
      ?>
      <article class="post-card reveal">
        <a href="<?= e($url) ?>" class="post-media"><img src="<?= e($img) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></a>
        <div class="post-body">
          <div class="post-meta">
            <?php if ($p['category']): ?><span class="cat"><?= e($p['category']) ?></span><?php endif; ?>
            <span><i class="far fa-calendar"></i> <?= e(date('d M Y', strtotime($date))) ?></span>
          </div>
          <h3><a href="<?= e($url) ?>"><?= e($p['title']) ?></a></h3>
          <p><?= e(excerpt(strip_tags($p['content']), 22)) ?></p>
          <a href="<?= e($url) ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="text-align:center;color:var(--c-muted)">No blog posts published yet.</p>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
