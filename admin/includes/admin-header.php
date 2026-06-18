<?php
require_once __DIR__ . '/../../config.php';
require_admin();

$site_name = setting('restaurant_name', 'Restaurant');
$current = basename($_SERVER['SCRIPT_NAME']);
$page_title = $page_title ?? 'Dashboard';

function nav_active(string $file, string $current, array $also = []): string {
    if ($file === $current || in_array($current, $also, true)) return 'active';
    return '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?> | <?= e($site_name) ?> Admin</title>
<meta name="robots" content="noindex, nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= e(SITE_URL) ?>/admin/assets/admin.css">
</head>
<body>
<div class="admin">
  <div class="sidebar-backdrop" id="sbBackdrop"></div>
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <div class="mk"><i class="fas fa-utensils"></i></div>
      <div><b><?= e($site_name) ?></b><small>Admin Panel</small></div>
    </div>
    <nav class="side-nav">
      <a href="<?= e(SITE_URL) ?>/admin/dashboard.php" class="<?= nav_active('dashboard.php',$current) ?>"><i class="fas fa-gauge-high"></i> Dashboard</a>

      <div class="grp">Content</div>
      <a href="<?= e(SITE_URL) ?>/admin/menu.php" class="<?= nav_active('menu.php',$current,['menu-add.php','menu-edit.php']) ?>"><i class="fas fa-burger"></i> Menu Items</a>
      <a href="<?= e(SITE_URL) ?>/admin/categories.php" class="<?= nav_active('categories.php',$current) ?>"><i class="fas fa-layer-group"></i> Categories</a>
      <a href="<?= e(SITE_URL) ?>/admin/offers.php" class="<?= nav_active('offers.php',$current,['offer-add.php','offer-edit.php']) ?>"><i class="fas fa-tags"></i> Offers</a>
      <a href="<?= e(SITE_URL) ?>/admin/gallery.php" class="<?= nav_active('gallery.php',$current) ?>"><i class="fas fa-images"></i> Gallery</a>
      <a href="<?= e(SITE_URL) ?>/admin/testimonials.php" class="<?= nav_active('testimonials.php',$current) ?>"><i class="fas fa-quote-left"></i> Testimonials</a>
      <a href="<?= e(SITE_URL) ?>/admin/blog-manager.php" class="<?= nav_active('blog-manager.php',$current,['blog-add.php','blog-edit.php']) ?>"><i class="fas fa-newspaper"></i> Blog</a>

      <div class="grp">Leads</div>
      <a href="<?= e(SITE_URL) ?>/admin/bookings.php" class="<?= nav_active('bookings.php',$current) ?>"><i class="fas fa-calendar-check"></i> Table Bookings</a>
      <a href="<?= e(SITE_URL) ?>/admin/enquiries.php" class="<?= nav_active('enquiries.php',$current) ?>"><i class="fas fa-envelope-open-text"></i> Enquiries</a>

      <div class="grp">Configuration</div>
      <a href="<?= e(SITE_URL) ?>/admin/settings.php" class="<?= nav_active('settings.php',$current) ?>"><i class="fas fa-sliders"></i> Site Settings</a>
      <a href="<?= e(SITE_URL) ?>/admin/seo-manager.php" class="<?= nav_active('seo-manager.php',$current) ?>"><i class="fas fa-magnifying-glass-chart"></i> SEO Manager</a>
    </nav>
    <div class="side-foot">
      <a href="<?= e(SITE_URL) ?>/index.php" target="_blank" class="btn btn-light btn-block btn-sm" style="margin-bottom:8px"><i class="fas fa-globe"></i> View Website</a>
      <a href="<?= e(SITE_URL) ?>/admin/logout.php" class="btn btn-danger btn-block btn-sm"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>
  </aside>

  <div class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:12px">
        <button class="menu-btn" id="menuBtn"><i class="fas fa-bars"></i></button>
        <h1><?= e($page_title) ?></h1>
      </div>
      <div class="right">
        <span class="who"><i class="fas fa-user-circle"></i> <?= e($_SESSION['admin_username'] ?? 'admin') ?></span>
      </div>
    </div>
    <div class="content">
      <?php foreach (get_flashes() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
      <?php endforeach; ?>
