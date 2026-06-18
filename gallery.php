<?php
$page_key = 'gallery';
require_once __DIR__ . '/config.php';
$gallery = $pdo->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY id DESC")->fetchAll();
include __DIR__ . '/header.php';
?>
<section class="page-banner" style="background-image:url('https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h1>Food Gallery</h1>
    <div class="breadcrumb"><a href="<?= e(SITE_URL) ?>/index.php">Home</a> / <span>Gallery</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Gallery</span>
      <h2>Our Dishes &amp; Ambience</h2>
      <p>Click any image to view it in full size.</p>
    </div>
    <?php if ($gallery): ?>
    <div class="gallery-grid">
      <?php foreach ($gallery as $g): $gi = image_url($g['image']); ?>
      <div class="gallery-item reveal" data-lightbox data-full="<?= e($gi) ?>">
        <img src="<?= e($gi) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
        <?php if ($g['title']): ?><span class="g-cap"><?= e($g['title']) ?></span><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="text-align:center;color:var(--c-muted)">No gallery images yet.</p>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
