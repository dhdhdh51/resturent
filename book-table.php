<?php
$page_key = 'book-table';
require_once __DIR__ . '/config.php';
$site_name = setting('restaurant_name', 'Our Restaurant');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $whatsapp= trim($_POST['whatsapp'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $guests  = (int)($_POST['guests'] ?? 1);
    $date    = trim($_POST['booking_date'] ?? '');
    $time    = trim($_POST['booking_time'] ?? '');
    $request = trim($_POST['special_request'] ?? '');

    if ($name === '') $errors[] = 'Please enter your name.';
    if ($phone === '') $errors[] = 'Please enter your phone number.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($date === '') $errors[] = 'Please choose a booking date.';
    if ($time === '') $errors[] = 'Please choose a booking time.';
    if ($guests < 1) $guests = 1;

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO table_bookings (name, phone, whatsapp, email, guests, booking_date, booking_time, special_request, status)
             VALUES (:n,:p,:w,:e,:g,:d,:t,:r,'new')"
        );
        $stmt->execute([
            ':n'=>$name, ':p'=>$phone, ':w'=>$whatsapp, ':e'=>$email,
            ':g'=>$guests, ':d'=>$date, ':t'=>$time, ':r'=>$request,
        ]);
        redirect(SITE_URL . '/thank-you.php?type=booking');
    }
}

include __DIR__ . '/header.php';
?>
<section class="page-banner" style="background-image:url('https://images.unsplash.com/photo-1592861956120-e524fc739696?auto=format&fit=crop&w=1600&q=80')">
  <div class="container">
    <h1>Book a Table</h1>
    <div class="breadcrumb"><a href="<?= e(SITE_URL) ?>/index.php">Home</a> / <span>Book Table</span></div>
  </div>
</section>

<section class="section section--cream">
  <div class="container" style="max-width:780px">
    <div class="sec-head reveal">
      <span class="eyebrow">Reservation</span>
      <h2>Reserve Your Table</h2>
      <p>Fill in your details and we will confirm your booking shortly.</p>
    </div>

    <?php if ($errors): ?>
    <div class="alert alert-error">
      <?php foreach ($errors as $err) echo '<div>• ' . e($err) . '</div>'; ?>
    </div>
    <?php endif; ?>

    <form class="form-card reveal" method="post" action="">
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="field"><label>Full Name <span class="req">*</span></label><input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required></div>
        <div class="field"><label>Phone <span class="req">*</span></label><input type="tel" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" required></div>
        <div class="field"><label>WhatsApp Number</label><input type="tel" name="whatsapp" value="<?= e($_POST['whatsapp'] ?? '') ?>"></div>
        <div class="field"><label>Email</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="field"><label>Number of Guests <span class="req">*</span></label>
          <select name="guests" required>
            <?php for ($i=1;$i<=20;$i++): ?><option value="<?= $i ?>" <?= (($_POST['guests'] ?? '')==$i)?'selected':'' ?>><?= $i ?> <?= $i==1?'Guest':'Guests' ?></option><?php endfor; ?>
          </select>
        </div>
        <div class="field"><label>Booking Date <span class="req">*</span></label><input type="date" name="booking_date" value="<?= e($_POST['booking_date'] ?? '') ?>" required></div>
        <div class="field"><label>Booking Time <span class="req">*</span></label><input type="time" name="booking_time" value="<?= e($_POST['booking_time'] ?? '') ?>" required></div>
        <div class="field full"><label>Special Request</label><textarea name="special_request" placeholder="Any seating preference, occasion, or note..."><?= e($_POST['special_request'] ?? '') ?></textarea></div>
      </div>
      <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-calendar-check"></i> Confirm Booking</button>
    </form>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
