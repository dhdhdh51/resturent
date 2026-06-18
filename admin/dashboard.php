<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/includes/admin-header.php';

$count = function (string $sql) use ($pdo): int {
    try { return (int)$pdo->query($sql)->fetchColumn(); } catch (Exception $e) { return 0; }
};

$stats = [
    'menu'      => $count("SELECT COUNT(*) FROM menu_items"),
    'bookings'  => $count("SELECT COUNT(*) FROM table_bookings"),
    'new_book'  => $count("SELECT COUNT(*) FROM table_bookings WHERE status='new'"),
    'enquiries' => $count("SELECT COUNT(*) FROM enquiries"),
    'new_enq'   => $count("SELECT COUNT(*) FROM enquiries WHERE status='new'"),
    'posts'     => $count("SELECT COUNT(*) FROM blog_posts"),
    'offers'    => $count("SELECT COUNT(*) FROM offers WHERE is_active=1"),
    'gallery'   => $count("SELECT COUNT(*) FROM gallery"),
];

$recentBookings = $pdo->query("SELECT * FROM table_bookings ORDER BY id DESC LIMIT 5")->fetchAll();
$recentEnq = $pdo->query("SELECT * FROM enquiries ORDER BY id DESC LIMIT 5")->fetchAll();

function status_tag(string $s): string {
    $map = ['new'=>'tag-blue','confirmed'=>'tag-green','contacted'=>'tag-gold','cancelled'=>'tag-red'];
    return '<span class="tag ' . ($map[$s] ?? 'tag-gray') . '">' . e(ucfirst($s)) . '</span>';
}
?>
<div class="stat-grid">
  <div class="stat"><div class="ic bg-orange"><i class="fas fa-burger"></i></div><div><div class="num"><?= $stats['menu'] ?></div><div class="lbl">Menu Items</div></div></div>
  <div class="stat"><div class="ic bg-blue"><i class="fas fa-calendar-check"></i></div><div><div class="num"><?= $stats['bookings'] ?></div><div class="lbl">Total Bookings</div></div></div>
  <div class="stat"><div class="ic bg-green"><i class="fas fa-bell"></i></div><div><div class="num"><?= $stats['new_book'] ?></div><div class="lbl">New Bookings</div></div></div>
  <div class="stat"><div class="ic bg-purple"><i class="fas fa-envelope-open-text"></i></div><div><div class="num"><?= $stats['enquiries'] ?></div><div class="lbl">Total Enquiries</div></div></div>
  <div class="stat"><div class="ic bg-pink"><i class="fas fa-newspaper"></i></div><div><div class="num"><?= $stats['posts'] ?></div><div class="lbl">Blog Posts</div></div></div>
  <div class="stat"><div class="ic bg-gold"><i class="fas fa-tags"></i></div><div><div class="num"><?= $stats['offers'] ?></div><div class="lbl">Active Offers</div></div></div>
  <div class="stat"><div class="ic bg-blue"><i class="fas fa-images"></i></div><div><div class="num"><?= $stats['gallery'] ?></div><div class="lbl">Gallery Images</div></div></div>
  <div class="stat"><div class="ic bg-orange"><i class="fas fa-envelope"></i></div><div><div class="num"><?= $stats['new_enq'] ?></div><div class="lbl">New Enquiries</div></div></div>
</div>

<div class="card">
  <div class="card-head"><h2>Quick Actions</h2></div>
  <div class="card-body">
    <div class="quick-actions">
      <a class="qa" href="<?= e(SITE_URL) ?>/admin/menu-add.php"><i class="fas fa-plus-circle"></i><span>Add Menu Item</span></a>
      <a class="qa" href="<?= e(SITE_URL) ?>/admin/offer-add.php"><i class="fas fa-tag"></i><span>Add Offer</span></a>
      <a class="qa" href="<?= e(SITE_URL) ?>/admin/blog-add.php"><i class="fas fa-pen-nib"></i><span>Write Blog Post</span></a>
      <a class="qa" href="<?= e(SITE_URL) ?>/admin/gallery.php"><i class="fas fa-image"></i><span>Manage Gallery</span></a>
      <a class="qa" href="<?= e(SITE_URL) ?>/admin/settings.php"><i class="fas fa-sliders"></i><span>Site Settings</span></a>
      <a class="qa" href="<?= e(SITE_URL) ?>/admin/seo-manager.php"><i class="fas fa-chart-line"></i><span>SEO Manager</span></a>
      <a class="qa" href="<?= e(SITE_URL) ?>/admin/bookings.php"><i class="fas fa-calendar"></i><span>View Bookings</span></a>
      <a class="qa" href="<?= e(SITE_URL) ?>/admin/enquiries.php"><i class="fas fa-inbox"></i><span>View Enquiries</span></a>
    </div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2>Recent Bookings</h2><a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/bookings.php">View All</a></div>
    <div class="card-body">
      <?php if ($recentBookings): ?>
      <div class="table-wrap"><table class="tbl">
        <thead><tr><th>Name</th><th>Guests</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recentBookings as $b): ?>
          <tr><td><?= e($b['name']) ?><br><small style="color:var(--a-muted)"><?= e($b['phone']) ?></small></td>
          <td><?= (int)$b['guests'] ?></td>
          <td><?= e($b['booking_date']) ?><br><small style="color:var(--a-muted)"><?= e($b['booking_time']) ?></small></td>
          <td><?= status_tag($b['status']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php else: ?><div class="empty"><i class="fas fa-calendar"></i> No bookings yet.</div><?php endif; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2>Recent Enquiries</h2><a class="btn btn-light btn-sm" href="<?= e(SITE_URL) ?>/admin/enquiries.php">View All</a></div>
    <div class="card-body">
      <?php if ($recentEnq): ?>
      <div class="table-wrap"><table class="tbl">
        <thead><tr><th>Name</th><th>Contact</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recentEnq as $en): ?>
          <tr><td><?= e($en['name']) ?></td>
          <td><?= e($en['phone'] ?: $en['email']) ?></td>
          <td><?= status_tag($en['status']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
      <?php else: ?><div class="empty"><i class="fas fa-inbox"></i> No enquiries yet.</div><?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
