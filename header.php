<?php
/**
 * Shared public header + dynamic SEO.
 * A page should set $page_key (e.g. 'home') before including this file.
 * Optionally set $seo_override = [...] for dynamic pages (e.g. single blog post).
 */
require_once __DIR__ . '/config.php';

$settings = load_settings($pdo);
$page_key = $page_key ?? 'home';

// Load SEO row for this page
$seo = isset($seo_override) && is_array($seo_override) ? $seo_override : get_seo($pdo, $page_key);

$site_name = setting('restaurant_name', 'Our Restaurant');

$meta_title       = $seo['meta_title']       ?? '' ?: setting('default_meta_title', $site_name);
$meta_description = $seo['meta_description'] ?? '' ?: setting('default_meta_description', '');
$meta_keywords    = $seo['meta_keywords']    ?? '' ?: setting('default_meta_keywords', '');
$robots           = $seo['robots_meta']      ?? '' ?: 'index, follow';
$canonical        = $seo['canonical_url']    ?? '';
if (empty($canonical)) {
    $canonical = SITE_URL . '/' . ltrim($_SERVER['REQUEST_URI'] ?? '', '/');
    $canonical = strtok($canonical, '?'); // strip query string
}
$og_title       = $seo['og_title']       ?? '' ?: $meta_title;
$og_description = $seo['og_description'] ?? '' ?: $meta_description;
$og_image       = !empty($seo['og_image']) ? image_url($seo['og_image']) : image_url(setting('hero_image'), '');
$tw_title       = $seo['twitter_title']       ?? '' ?: $meta_title;
$tw_description = $seo['twitter_description'] ?? '' ?: $meta_description;
$tw_image       = !empty($seo['twitter_image']) ? image_url($seo['twitter_image']) : $og_image;
$schema_json    = $seo['schema_json'] ?? '';
$header_scripts = $seo['custom_header_scripts'] ?? '';

// Colors
$c_primary   = setting('primary_color', '#1a1a1a');
$c_secondary = setting('secondary_color', '#f5a623');
$c_button    = setting('button_color', '#ff6b1a');
$c_cream     = setting('accent_cream', '#fff8ec');

// Contact
$wa_number = setting('whatsapp_number', '');
$phone     = setting('phone_number', '');
$wa_order  = whatsapp_link($wa_number, 'Hi, I would like to place an order from ' . $site_name . '.');

$logo    = image_url(setting('logo'), '');
$favicon = image_url(setting('favicon'), '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= e($meta_title) ?></title>
<meta name="description" content="<?= e($meta_description) ?>">
<meta name="keywords" content="<?= e($meta_keywords) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($site_name) ?>">
<meta property="og:title" content="<?= e($og_title) ?>">
<meta property="og:description" content="<?= e($og_description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<?php if ($og_image): ?><meta property="og:image" content="<?= e($og_image) ?>"><?php endif; ?>

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($tw_title) ?>">
<meta name="twitter:description" content="<?= e($tw_description) ?>">
<?php if ($tw_image): ?><meta name="twitter:image" content="<?= e($tw_image) ?>"><?php endif; ?>

<?php if ($sc = setting('search_console')): ?>
<meta name="google-site-verification" content="<?= e($sc) ?>">
<?php endif; ?>

<?php if ($favicon): ?><link rel="icon" href="<?= e($favicon) ?>"><?php endif; ?>

<!-- Fonts & icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= e(SITE_URL) ?>/assets/css/style.css">

<!-- Dynamic brand colors -->
<style>
:root{
  --c-primary: <?= e($c_primary) ?>;
  --c-secondary: <?= e($c_secondary) ?>;
  --c-button: <?= e($c_button) ?>;
  --c-cream: <?= e($c_cream) ?>;
}
</style>

<!-- LocalBusiness / Restaurant schema -->
<?php if (trim($schema_json) !== ''): ?>
<script type="application/ld+json"><?= $schema_json ?></script>
<?php else: ?>
<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'Restaurant',
  'name' => $site_name,
  'image' => $og_image ?: null,
  'description' => setting('default_meta_description', ''),
  'servesCuisine' => 'Multi-cuisine',
  'priceRange' => '$$',
  'telephone' => $phone,
  'url' => SITE_URL,
  'address' => [
    '@type' => 'PostalAddress',
    'streetAddress' => setting('address', ''),
  ],
  'openingHours' => setting('opening_hours', ''),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<?php endif; ?>

<!-- Google Analytics -->
<?php if ($ga = setting('google_analytics')): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= e($ga) ?>');
</script>
<?php endif; ?>

<!-- Facebook Pixel -->
<?php if ($fbp = setting('facebook_pixel')): ?>
<script>
  !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
  n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
  document,'script','https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '<?= e($fbp) ?>'); fbq('track', 'PageView');
</script>
<?php endif; ?>

<!-- Custom per-page header scripts -->
<?= $header_scripts ?>

</head>
<body>

<div class="nav-backdrop"></div>

<header class="site-header">
  <div class="container">
    <nav class="nav">
      <a class="brand" href="<?= e(SITE_URL) ?>/index.php">
        <?php if ($logo): ?>
          <img src="<?= e($logo) ?>" alt="<?= e($site_name) ?> logo">
        <?php endif; ?>
        <span>
          <span class="brand-text"><?= e($site_name) ?></span>
          <span class="brand-tag"><?= e(setting('tagline', '')) ?></span>
        </span>
      </a>

      <ul class="nav-menu">
        <li><a href="<?= e(SITE_URL) ?>/index.php">Home</a></li>
        <li><a href="<?= e(SITE_URL) ?>/about.php">About</a></li>
        <li><a href="<?= e(SITE_URL) ?>/menu.php">Menu</a></li>
        <li><a href="<?= e(SITE_URL) ?>/offers.php">Offers</a></li>
        <li><a href="<?= e(SITE_URL) ?>/gallery.php">Gallery</a></li>
        <li><a href="<?= e(SITE_URL) ?>/book-table.php">Book Table</a></li>
        <li><a href="<?= e(SITE_URL) ?>/blog.php">Blog</a></li>
        <li><a href="<?= e(SITE_URL) ?>/contact.php">Contact</a></li>
      </ul>

      <div class="nav-actions">
        <a href="<?= e($wa_order) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
          <i class="fab fa-whatsapp"></i> Order on WhatsApp
        </a>
        <button class="nav-toggle" aria-label="Toggle menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </nav>
  </div>
</header>
