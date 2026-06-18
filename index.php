<?php
$page_key = 'home';
require_once __DIR__ . '/config.php';

$site_name = setting('restaurant_name', 'Our Restaurant');
$wa_number = setting('whatsapp_number', '');

// Data
$bestsellers = $pdo->query(
  "SELECT m.*, c.category_name FROM menu_items m
   LEFT JOIN menu_categories c ON c.id = m.category_id
   WHERE m.is_active = 1 ORDER BY m.is_best_seller DESC, m.id DESC LIMIT 6"
)->fetchAll();

$offers = $pdo->query("SELECT * FROM offers WHERE is_active = 1 ORDER BY id DESC LIMIT 4")->fetchAll();
$gallery = $pdo->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY id DESC LIMIT 8")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY id DESC LIMIT 6")->fetchAll();

$hero_image = image_url(setting('hero_image'), 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80');
$featured_offer = $offers[0] ?? null;

include __DIR__ . '/header.php';
?>

<!-- ===================== HERO ===================== -->
<section class="hero" style="background-image:url('<?= e($hero_image) ?>')">
  <div class="container">
    <div class="hero-inner">
      <div class="hero-text reveal">
        <span class="hero-badge"><span class="dot"></span> <?= e(setting('tagline', 'Premium Dining Experience')) ?></span>
        <h1><?= e(setting('hero_heading', 'Delicious Food, Fresh Taste, Perfect Experience')) ?></h1>
        <p class="lead"><?= e(setting('hero_subheading', '')) ?></p>
        <div class="hero-btns">
          <a href="<?= e(SITE_URL) ?>/menu.php" class="btn btn-gold"><i class="fas fa-utensils"></i> View Menu</a>
          <a href="<?= e(whatsapp_link($wa_number, 'Hi, I would like to place an order from ' . $site_name . '.')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><i class="fab fa-whatsapp"></i> Order on WhatsApp</a>
          <a href="<?= e(SITE_URL) ?>/book-table.php" class="btn btn-outline"><i class="fas fa-calendar-check"></i> Book a Table</a>
        </div>
        <div class="hero-tags">
          <span><i class="fas fa-leaf"></i> Fresh Ingredients</span>
          <span><i class="fas fa-bolt"></i> Fast Service</span>
          <span><i class="fas fa-award"></i> Best Taste</span>
        </div>
      </div>

      <?php if ($featured_offer): ?>
      <div class="hero-card reveal">
        <span class="hc-tag">Today's Special</span>
        <?php if ($featured_offer['offer_image']): ?>
        <div class="hc-img"><img src="<?= e(image_url($featured_offer['offer_image'])) ?>" alt="<?= e($featured_offer['offer_title']) ?>"></div>
        <?php endif; ?>
        <h3><?= e($featured_offer['offer_title']) ?></h3>
        <p><?= e(excerpt($featured_offer['offer_description'], 16)) ?></p>
        <a href="<?= e(SITE_URL) ?>/offers.php" class="btn btn-primary btn-sm btn-block">Grab the Offer</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <div class="scroll-cue"><span class="mouse"></span> Scroll</div>
</section>

<!-- ===================== TRUST STRIP ===================== -->
<section class="trust-strip">
  <div class="container">
    <div class="trust-grid">
      <div class="trust-item"><i class="fas fa-seedling"></i> Fresh Food</div>
      <div class="trust-item"><i class="fas fa-truck-fast"></i> Fast Delivery</div>
      <div class="trust-item"><i class="fas fa-people-roof"></i> Family Restaurant</div>
      <div class="trust-item"><i class="fas fa-hand-sparkles"></i> Hygienic Kitchen</div>
      <div class="trust-item"><i class="fas fa-medal"></i> Best Quality</div>
      <div class="trust-item"><i class="fas fa-mobile-screen"></i> Easy Online Order</div>
    </div>
  </div>
</section>

<!-- ===================== ABOUT ===================== -->
<section class="section">
  <div class="container">
    <div class="about-grid">
      <div class="about-media reveal">
        <div class="main-img"><img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=80" alt="Our restaurant"></div>
        <div class="exp-badge"><span class="num">15+</span><span class="lbl">Years of Taste</span></div>
      </div>
      <div class="about-content reveal">
        <span class="eyebrow" style="color:var(--c-button);font-weight:700;letter-spacing:.2em;text-transform:uppercase;font-size:.75rem;">About <?= e($site_name) ?></span>
        <h2>A Place Where Every Meal Feels Like Home</h2>
        <p><?= e(setting('about_content', '')) ?></p>
        <ul class="about-points">
          <li><i class="fas fa-circle-check"></i> Farm-fresh ingredients</li>
          <li><i class="fas fa-circle-check"></i> Expert in-house chefs</li>
          <li><i class="fas fa-circle-check"></i> Hygienic preparation</li>
          <li><i class="fas fa-circle-check"></i> Affordable pricing</li>
        </ul>
        <a href="<?= e(SITE_URL) ?>/about.php" class="btn btn-dark">Read Our Story</a>
      </div>
    </div>
  </div>
</section>

<!-- ===================== POPULAR MENU ===================== -->
<section class="section section--cream">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Our Menu</span>
      <h2>Popular &amp; Best Selling Dishes</h2>
      <p>Hand-picked favourites loved by our customers, prepared fresh every single day.</p>
    </div>
    <div class="menu-grid">
      <?php foreach ($bestsellers as $item):
        $img = image_url($item['item_image'], 'https://via.placeholder.com/600x400?text=Dish');
        $hasDisc = $item['discount_price'] !== null && $item['discount_price'] > 0;
        $waMsg = 'Hi, I want to order ' . $item['item_name'] . ' from your restaurant.';
      ?>
      <article class="dish-card reveal">
        <div class="dish-media">
          <img src="<?= e($img) ?>" alt="<?= e($item['item_name']) ?>" loading="lazy">
          <div class="dish-badges">
            <?php if ($item['is_best_seller']): ?><span class="badge badge-seller"><i class="fas fa-fire"></i> Best Seller</span><?php endif; ?>
            <?php if ($hasDisc): ?><span class="badge badge-off">Save <?= e(money($item['price'] - $item['discount_price'])) ?></span><?php endif; ?>
          </div>
          <span class="foodtype <?= $item['food_type'] === 'veg' ? 'veg' : 'nonveg' ?>" title="<?= e($item['food_type']) ?>"></span>
        </div>
        <div class="dish-body">
          <span class="dish-cat"><?= e($item['category_name'] ?? 'Special') ?></span>
          <h3><?= e($item['item_name']) ?></h3>
          <p class="dish-desc"><?= e(excerpt($item['description'], 16)) ?></p>
          <div class="dish-foot">
            <span class="dish-price">
              <?php if ($hasDisc): ?><span class="old"><?= e(money($item['price'])) ?></span><?= e(money($item['discount_price'])) ?><?php else: ?><?= e(money($item['price'])) ?><?php endif; ?>
            </span>
            <a href="<?= e(whatsapp_link($wa_number, $waMsg)) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-sm"><i class="fab fa-whatsapp"></i> Order</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:42px" class="reveal">
      <a href="<?= e(SITE_URL) ?>/menu.php" class="btn btn-primary">Explore Full Menu <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ===================== OFFERS ===================== -->
<?php if ($offers): ?>
<section class="section">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Limited Time</span>
      <h2>Special Offers &amp; Combos</h2>
      <p>Grab these delicious deals before they are gone.</p>
    </div>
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
  </div>
</section>
<?php endif; ?>

<!-- ===================== WHY CHOOSE US ===================== -->
<section class="section section--dark">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Why Choose Us</span>
      <h2>The <?= e($site_name) ?> Difference</h2>
      <p>We obsess over quality, taste and your dining experience.</p>
    </div>
    <div class="why-grid">
      <?php
      $why = [
        ['leaf','Fresh Ingredients','We source the freshest produce daily for unbeatable flavour and quality.'],
        ['hat-chef','Experienced Chefs','Our skilled chefs craft every dish with passion and precision.'],
        ['hand-sparkles','Hygienic Kitchen','Spotless, sanitised kitchens that meet the highest safety standards.'],
        ['tags','Affordable Prices','Premium food that fits comfortably within your budget.'],
        ['bolt','Quick Service','Fast preparation and delivery so your food arrives hot and fresh.'],
        ['mobile-screen','Online Order Support','Order easily on WhatsApp or call - we are always ready to serve.'],
      ];
      foreach ($why as $w):
        $icon = $w[0] === 'hat-chef' ? 'fa-utensils' : 'fa-' . $w[0];
      ?>
      <div class="why-card reveal">
        <div class="why-ico"><i class="fas <?= e($icon) ?>"></i></div>
        <h3><?= e($w[1]) ?></h3>
        <p><?= e($w[2]) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== GALLERY ===================== -->
<?php if ($gallery): ?>
<section class="section">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Gallery</span>
      <h2>A Feast for Your Eyes</h2>
      <p>Take a look at our delicious dishes and warm ambience.</p>
    </div>
    <div class="gallery-grid">
      <?php foreach ($gallery as $g): $gi = image_url($g['image']); ?>
      <div class="gallery-item" data-lightbox data-full="<?= e($gi) ?>">
        <img src="<?= e($gi) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
        <?php if ($g['title']): ?><span class="g-cap"><?= e($g['title']) ?></span><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:38px" class="reveal">
      <a href="<?= e(SITE_URL) ?>/gallery.php" class="btn btn-dark">View Full Gallery</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===================== BOOKING CTA ===================== -->
<section class="cta-banner" style="background-image:url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h2>Reserve Your Table Today</h2>
    <p>Book your table in advance and enjoy a comfortable dining experience with your family and friends.</p>
    <a href="<?= e(SITE_URL) ?>/book-table.php" class="btn btn-gold"><i class="fas fa-calendar-check"></i> Book Table Now</a>
  </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<?php if ($testimonials): ?>
<section class="section section--cream">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Testimonials</span>
      <h2>What Our Guests Say</h2>
      <p>Real reviews from our happy customers.</p>
    </div>
    <div class="testi-grid">
      <?php foreach (array_slice($testimonials, 0, 3) as $t):
        $photo = image_url($t['photo'], 'https://i.pravatar.cc/150?img=15');
        $rating = (int)$t['rating'];
      ?>
      <div class="testi-card reveal">
        <span class="quote">&ldquo;</span>
        <div class="testi-stars"><?php for($i=0;$i<5;$i++) echo $i < $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; ?></div>
        <p class="review"><?= e($t['review']) ?></p>
        <div class="testi-person">
          <img src="<?= e($photo) ?>" alt="<?= e($t['customer_name']) ?>">
          <div><span class="name"><?= e($t['customer_name']) ?></span><br><span class="city"><?= e($t['city']) ?></span></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===================== FAQ ===================== -->
<section class="section">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">FAQ</span>
      <h2>Frequently Asked Questions</h2>
    </div>
    <div class="faq-wrap">
      <?php
      $faqs = [
        ['Do you accept online orders?', 'Yes! You can order easily through our WhatsApp button on any menu item, or simply call us to place your order.'],
        ['Can I book a table online?', 'Absolutely. Use our Book a Table page to reserve your seat in advance and we will confirm your booking.'],
        ['Do you provide home delivery?', 'Yes, we offer home delivery in nearby areas. Order on WhatsApp and share your location for quick delivery.'],
        ['Do you have vegetarian options?', 'Of course. Our menu features a wide range of delicious vegetarian dishes, clearly marked with a green veg indicator.'],
        ['What are your opening hours?', setting('opening_hours', 'We are open every day. Please check our contact page for exact timings.')],
        ['Can I order on WhatsApp?', 'Yes. Just tap the WhatsApp order button on any dish and your message is pre-filled - it could not be easier.'],
      ];
      foreach ($faqs as $f):
      ?>
      <div class="faq-item reveal">
        <div class="faq-q"><span><?= e($f[0]) ?></span> <i class="fas fa-plus"></i></div>
        <div class="faq-a"><p><?= e($f[1]) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== FINAL CTA ===================== -->
<section class="section section--dark final-cta">
  <div class="container reveal">
    <span class="eyebrow" style="color:var(--c-secondary);font-weight:700;letter-spacing:.2em;text-transform:uppercase;font-size:.78rem;">Hungry?</span>
    <h2>Order Your Favourite Food Now</h2>
    <div class="btns">
      <a href="<?= e(whatsapp_link($wa_number, 'Hi, I would like to place an order from ' . $site_name . '.')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Order</a>
      <?php if ($phone = setting('phone_number')): ?>
      <a href="tel:<?= e(preg_replace('/[^0-9+]/','',$phone)) ?>" class="btn btn-gold"><i class="fas fa-phone"></i> Call Now</a>
      <?php endif; ?>
      <a href="<?= e(SITE_URL) ?>/menu.php" class="btn btn-outline"><i class="fas fa-utensils"></i> View Menu</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
