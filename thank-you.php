<?php
$page_key = 'home';
require_once __DIR__ . '/config.php';
$site_name = setting('restaurant_name', 'Our Restaurant');
$wa_number = setting('whatsapp_number', '');
$type = $_GET['type'] ?? '';

$messages = [
  'booking' => ['Booking Received!', 'Thank you for your reservation. Our team will contact you shortly to confirm your table.'],
  'enquiry' => ['Message Sent!', 'Thank you for reaching out. We will get back to you as soon as possible.'],
];
$msg = $messages[$type] ?? ['Thank You!', 'Your request has been received successfully.'];

// noindex this page
$seo_override = ['robots_meta' => 'noindex, nofollow', 'meta_title' => 'Thank You | ' . $site_name];
include __DIR__ . '/header.php';
?>
<section class="section section--cream" style="min-height:72vh;display:flex;align-items:center;padding-top:140px">
  <div class="container" style="max-width:640px;text-align:center">
    <div class="reveal in">
      <div style="width:110px;height:110px;border-radius:50%;margin:0 auto 26px;background:linear-gradient(135deg,var(--c-button),var(--c-secondary));display:grid;place-items:center;color:#fff;font-size:3rem;box-shadow:var(--shadow)">
        <i class="fas fa-check"></i>
      </div>
      <h1 style="font-size:clamp(2rem,5vw,3rem);margin-bottom:14px"><?= e($msg[0]) ?></h1>
      <p style="color:var(--c-muted);font-size:1.1rem;margin-bottom:30px"><?= e($msg[1]) ?></p>
      <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
        <a href="<?= e(SITE_URL) ?>/index.php" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
        <a href="<?= e(SITE_URL) ?>/menu.php" class="btn btn-dark"><i class="fas fa-utensils"></i> Browse Menu</a>
        <a href="<?= e(whatsapp_link($wa_number,'Hi '.$site_name.'!')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
