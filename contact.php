<?php
$page_key = 'contact';
require_once __DIR__ . '/config.php';
$site_name = setting('restaurant_name', 'Our Restaurant');
$wa_number = setting('whatsapp_number', '');
$phone     = setting('phone_number', '');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name    = trim($_POST['name'] ?? '');
    $cphone  = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Please enter your name.';
    if ($message === '') $errors[] = 'Please enter your message.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO enquiries (name, phone, email, message, status) VALUES (:n,:p,:e,:m,'new')");
        $stmt->execute([':n'=>$name, ':p'=>$cphone, ':e'=>$email, ':m'=>$message]);
        redirect(SITE_URL . '/thank-you.php?type=enquiry');
    }
}

include __DIR__ . '/header.php';
?>
<section class="page-banner" style="background-image:url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h1>Contact Us</h1>
    <div class="breadcrumb"><a href="<?= e(SITE_URL) ?>/index.php">Home</a> / <span>Contact</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="reveal">
        <div class="sec-head" style="text-align:left;margin:0 0 26px">
          <span class="eyebrow" style="margin:0">Get in Touch</span>
          <h2 style="text-align:left">We'd Love to Hear From You</h2>
        </div>
        <div class="info-list">
          <div class="info-item"><div class="ico"><i class="fas fa-location-dot"></i></div><div><h4>Address</h4><p><?= e(setting('address','')) ?></p></div></div>
          <?php if ($phone): ?><div class="info-item"><div class="ico"><i class="fas fa-phone"></i></div><div><h4>Phone</h4><a href="tel:<?= e(preg_replace('/[^0-9+]/','',$phone)) ?>"><?= e($phone) ?></a></div></div><?php endif; ?>
          <div class="info-item"><div class="ico"><i class="fab fa-whatsapp"></i></div><div><h4>WhatsApp</h4><a href="<?= e(whatsapp_link($wa_number,'Hi, I have a question about '.$site_name)) ?>" target="_blank" rel="noopener">Chat with us</a></div></div>
          <?php if ($em = setting('email')): ?><div class="info-item"><div class="ico"><i class="fas fa-envelope"></i></div><div><h4>Email</h4><a href="mailto:<?= e($em) ?>"><?= e($em) ?></a></div></div><?php endif; ?>
          <div class="info-item"><div class="ico"><i class="fas fa-clock"></i></div><div><h4>Opening Hours</h4><p><?= e(setting('opening_hours','')) ?></p></div></div>
        </div>
      </div>

      <div class="reveal">
        <?php if ($errors): ?>
        <div class="alert alert-error"><?php foreach ($errors as $err) echo '<div>• '.e($err).'</div>'; ?></div>
        <?php endif; ?>
        <form class="form-card" method="post" action="">
          <?= csrf_field() ?>
          <div class="field"><label>Your Name <span class="req">*</span></label><input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required></div>
          <div class="field"><label>Phone</label><input type="tel" name="phone" value="<?= e($_POST['phone'] ?? '') ?>"></div>
          <div class="field"><label>Email</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>"></div>
          <div class="field"><label>Message <span class="req">*</span></label><textarea name="message" required><?= e($_POST['message'] ?? '') ?></textarea></div>
          <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-paper-plane"></i> Send Message</button>
        </form>
      </div>
    </div>

    <?php if ($map = setting('map_embed')): ?>
    <div class="map-wrap reveal" style="margin-top:46px"><?= $map ?></div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
