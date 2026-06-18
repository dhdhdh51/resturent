<?php
$page_key = 'menu';
require_once __DIR__ . '/config.php';
$site_name = setting('restaurant_name', 'Our Restaurant');
$wa_number = setting('whatsapp_number', '');

$categories = $pdo->query("SELECT * FROM menu_categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$items = $pdo->query(
  "SELECT m.*, c.category_name, c.category_slug FROM menu_items m
   LEFT JOIN menu_categories c ON c.id = m.category_id
   WHERE m.is_active = 1 ORDER BY m.is_best_seller DESC, m.id DESC"
)->fetchAll();

include __DIR__ . '/header.php';
?>
<section class="page-banner" style="background-image:url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h1>Our Menu</h1>
    <div class="breadcrumb"><a href="<?= e(SITE_URL) ?>/index.php">Home</a> / <span>Menu</span></div>
  </div>
</section>

<section class="section section--cream">
  <div class="container">
    <div class="menu-tools reveal">
      <div class="menu-search">
        <i class="fas fa-search"></i>
        <input type="text" id="menuSearch" placeholder="Search for a dish...">
      </div>
      <div class="filter-chips" data-veg>
        <button class="chip active" data-group="type" data-filter="all">All</button>
        <button class="chip" data-group="type" data-filter="veg"><i class="fas fa-leaf" style="color:#2e7d32"></i> Veg</button>
        <button class="chip" data-group="type" data-filter="non-veg"><i class="fas fa-drumstick-bite" style="color:#c62828"></i> Non-Veg</button>
      </div>
    </div>

    <div class="filter-chips reveal" style="margin-bottom:34px">
      <button class="chip active" data-group="cat" data-filter="all">All Categories</button>
      <?php foreach ($categories as $c): ?>
      <button class="chip" data-group="cat" data-filter="<?= e($c['category_slug']) ?>"><?= e($c['category_name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="menu-grid" id="menuGrid">
      <?php foreach ($items as $item):
        $img = image_url($item['item_image'], 'https://via.placeholder.com/600x400?text=Dish');
        $hasDisc = $item['discount_price'] !== null && $item['discount_price'] > 0;
        $waMsg = 'Hi, I want to order ' . $item['item_name'] . ' from your restaurant.';
      ?>
      <article class="dish-card reveal" data-dish data-cat="<?= e($item['category_slug']) ?>" data-type="<?= e($item['food_type']) ?>" data-name="<?= e($item['item_name']) ?>">
        <div class="dish-media">
          <img src="<?= e($img) ?>" alt="<?= e($item['item_name']) ?>" loading="lazy">
          <div class="dish-badges">
            <?php if ($item['is_best_seller']): ?><span class="badge badge-seller"><i class="fas fa-fire"></i> Best Seller</span><?php endif; ?>
            <?php if ($hasDisc): ?><span class="badge badge-off">Save <?= e(money($item['price'] - $item['discount_price'])) ?></span><?php endif; ?>
          </div>
          <span class="foodtype <?= $item['food_type'] === 'veg' ? 'veg' : 'nonveg' ?>" title="<?= e($item['food_type']) ?>"></span>
        </div>
        <div class="dish-body">
          <span class="dish-cat"><?= e($item['category_name'] ?? 'Special') ?> · <span class="spicy"><?= e(ucfirst($item['spicy_level'])) ?></span></span>
          <h3><?= e($item['item_name']) ?></h3>
          <p class="dish-desc"><?= e(excerpt($item['description'], 18)) ?></p>
          <div class="dish-foot">
            <span class="dish-price">
              <?php if ($hasDisc): ?><span class="old"><?= e(money($item['price'])) ?></span><?= e(money($item['discount_price'])) ?><?php else: ?><?= e(money($item['price'])) ?><?php endif; ?>
            </span>
            <a href="<?= e(whatsapp_link($wa_number, $waMsg)) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-sm"><i class="fab fa-whatsapp"></i> Order</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
      <div class="no-results"><i class="fas fa-utensils" style="font-size:2rem;margin-bottom:12px;display:block"></i> No dishes match your search.</div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
