<?php
$page_key = 'offers';
require_once __DIR__ . '/config.php';
$site_name = setting('restaurant_name', 'Our Restaurant');
$wa_number = setting('whatsapp_number', '');
$offers = $pdo->query("SELECT * FROM offers WHERE is_active = 1 ORDER BY id DESC")->fetchAll();
include __DIR__ . '/header.php';
?>
<section class="page-banner" style="background-image:url('https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h1>Special Offers</h1>
    <div class="breadcrumb"><a href="<?= e(SITE_URL) ?>/index.php">Home</a> / <span>Offers</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Save More</span>
      <h2>Today's Best Deals &amp; Combos</h2>
      <p>Order on WhatsApp and mention the offer to claim your discount.</p>
    </div>
    <?php if ($offers): ?>
    <div class="offers-grid">
      <?php foreach ($offers as $offer):
        $oimg = image_url($offer['offer_image'], 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80');
      ?>
      <article class="offer-card reveal">
        <img src="<?= e($oimg) ?>" alt="<?= e($offer['offer_title']) ?>" loading="lazy">
        <div class="offer-body">
          <?php if ($offer['discount_text']): ?><span class="offer-disc"><?= e($offer['discount_text']) ?></span><?php endif; ?>
          <h3><?= e($offer['offer_title']) ?></h3>
          <p><?= e($offer['offer_description']) ?></p>
          <?php if ($offer['valid_till']): ?><div class="offer-valid"><i class="fas fa-clock"></i> Valid till <?= e(date('d M Y', strtotime($offer['valid_till']))) ?></div><?php endif; ?>
          <a href="<?= e(whatsapp_link($wa_number, 'Hi, I am interested in the offer: ' . $offer['offer_title'])) ?>" target="_blank" rel="noopener" class="btn btn-gold btn-sm">Claim Offer</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="text-align:center;color:var(--c-muted)">No active offers right now. Please check back soon!</p>
    <?php endif; ?>
  </div>
</section>

<section class="section section--dark final-cta">
  <div class="container reveal">
    <h2>Ready to Order?</h2>
    <div class="btns">
      <a href="<?= e(whatsapp_link($wa_number, 'Hi, I would like to order from ' . $site_name . '.')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><i class="fab fa-whatsapp"></i> Order on WhatsApp</a>
      <a href="<?= e(SITE_URL) ?>/menu.php" class="btn btn-outline">View Menu</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
