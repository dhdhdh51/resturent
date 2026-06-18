<?php
$page_key = 'about';
require_once __DIR__ . '/config.php';
$site_name = setting('restaurant_name', 'Our Restaurant');
$testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY id DESC LIMIT 4")->fetchAll();
include __DIR__ . '/header.php';
?>
<section class="page-banner" style="background-image:url('https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h1>About Us</h1>
    <div class="breadcrumb"><a href="<?= e(SITE_URL) ?>/index.php">Home</a> / <span>About</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="about-grid">
      <div class="about-media reveal">
        <div class="main-img"><img src="https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=900&q=80" alt="About <?= e($site_name) ?>"></div>
        <div class="exp-badge"><span class="num">15+</span><span class="lbl">Years of Taste</span></div>
      </div>
      <div class="about-content reveal">
        <span class="eyebrow" style="color:var(--c-button);font-weight:700;letter-spacing:.2em;text-transform:uppercase;font-size:.75rem;">Our Story</span>
        <h2>Serving Happiness, One Plate at a Time</h2>
        <p><?= nl2br(e(setting('about_content', ''))) ?></p>
        <ul class="about-points">
          <li><i class="fas fa-circle-check"></i> Fresh ingredients daily</li>
          <li><i class="fas fa-circle-check"></i> Authentic recipes</li>
          <li><i class="fas fa-circle-check"></i> Warm hospitality</li>
          <li><i class="fas fa-circle-check"></i> Hygienic kitchen</li>
        </ul>
        <a href="<?= e(SITE_URL) ?>/menu.php" class="btn btn-primary">Explore Our Menu</a>
      </div>
    </div>
  </div>
</section>

<section class="section section--dark">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Our Values</span>
      <h2>What Makes Us Special</h2>
    </div>
    <div class="why-grid">
      <?php
      $vals = [
        ['utensils','Quality Food','Every dish is crafted with the finest ingredients and authentic recipes.'],
        ['heart','Made with Love','Our chefs pour passion into every plate that leaves the kitchen.'],
        ['hand-sparkles','Clean & Hygienic','We maintain the highest standards of kitchen hygiene and safety.'],
      ];
      foreach ($vals as $v): ?>
      <div class="why-card reveal">
        <div class="why-ico"><i class="fas fa-<?= e($v[0]) ?>"></i></div>
        <h3><?= e($v[1]) ?></h3><p><?= e($v[2]) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($testimonials): ?>
<section class="section section--cream">
  <div class="container">
    <div class="sec-head reveal"><span class="eyebrow">Testimonials</span><h2>Loved by Our Guests</h2></div>
    <div class="testi-grid">
      <?php foreach (array_slice($testimonials,0,3) as $t): $photo = image_url($t['photo'], 'https://i.pravatar.cc/150?img=15'); $rating=(int)$t['rating']; ?>
      <div class="testi-card reveal">
        <span class="quote">&ldquo;</span>
        <div class="testi-stars"><?php for($i=0;$i<5;$i++) echo $i<$rating?'<i class="fas fa-star"></i>':'<i class="far fa-star"></i>'; ?></div>
        <p class="review"><?= e($t['review']) ?></p>
        <div class="testi-person"><img src="<?= e($photo) ?>" alt="<?= e($t['customer_name']) ?>"><div><span class="name"><?= e($t['customer_name']) ?></span><br><span class="city"><?= e($t['city']) ?></span></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="cta-banner" style="background-image:url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h2>Come Dine With Us</h2>
    <p>Reserve your table or order online and taste the difference today.</p>
    <a href="<?= e(SITE_URL) ?>/book-table.php" class="btn btn-gold">Book a Table</a>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
