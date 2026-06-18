<?php
/**
 * Shared public footer.
 * Optionally set $footer_scripts (string) before include for per-page footer SEO scripts.
 */
$site_name = setting('restaurant_name', 'Our Restaurant');
$wa_number = setting('whatsapp_number', '');
$phone     = setting('phone_number', '');
$wa_order  = whatsapp_link($wa_number, 'Hi, I would like to place an order from ' . $site_name . '.');
$footer_custom = $footer_scripts ?? '';
if (isset($seo['custom_footer_scripts']) && trim((string)$seo['custom_footer_scripts']) !== '') {
    $footer_custom .= $seo['custom_footer_scripts'];
}
?>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <span class="brand-text"><?= e($site_name) ?></span>
        <p class="footer-about"><?= e(excerpt(setting('about_content', ''), 26)) ?></p>
        <div class="social-row">
          <?php if ($l = setting('facebook_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
          <?php if ($l = setting('instagram_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a><?php endif; ?>
          <?php if ($l = setting('youtube_link')): ?><a href="<?= e($l) ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a><?php endif; ?>
          <a href="<?= e($wa_order) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

      <div>
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <li><a href="<?= e(SITE_URL) ?>/index.php">Home</a></li>
          <li><a href="<?= e(SITE_URL) ?>/about.php">About Us</a></li>
          <li><a href="<?= e(SITE_URL) ?>/menu.php">Our Menu</a></li>
          <li><a href="<?= e(SITE_URL) ?>/offers.php">Offers</a></li>
          <li><a href="<?= e(SITE_URL) ?>/gallery.php">Gallery</a></li>
        </ul>
      </div>

      <div>
        <h4>More</h4>
        <ul class="footer-links">
          <li><a href="<?= e(SITE_URL) ?>/book-table.php">Book a Table</a></li>
          <li><a href="<?= e(SITE_URL) ?>/blog.php">Blog</a></li>
          <li><a href="<?= e(SITE_URL) ?>/contact.php">Contact</a></li>
          <li><a href="<?= e($wa_order) ?>" target="_blank" rel="noopener">Order on WhatsApp</a></li>
          <li><a href="<?= e(SITE_URL) ?>/admin/login.php">Admin Login</a></li>
        </ul>
      </div>

      <div>
        <h4>Reach Us</h4>
        <ul class="footer-contact">
          <li><i class="fas fa-location-dot"></i> <span><?= e(setting('address', '')) ?></span></li>
          <?php if ($phone): ?><li><i class="fas fa-phone"></i> <a href="tel:<?= e(preg_replace('/[^0-9+]/','',$phone)) ?>"><?= e($phone) ?></a></li><?php endif; ?>
          <?php if ($em = setting('email')): ?><li><i class="fas fa-envelope"></i> <a href="mailto:<?= e($em) ?>"><?= e($em) ?></a></li><?php endif; ?>
          <li><i class="fas fa-clock"></i> <span><?= e(setting('opening_hours', '')) ?></span></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p><?= e(setting('footer_text', '© ' . date('Y') . ' ' . $site_name)) ?> &nbsp;·&nbsp; Built with <i class="fas fa-heart" style="color:var(--c-button)"></i></p>
    </div>
  </div>
</footer>

<!-- Floating buttons -->
<div class="float-btns">
  <a href="<?= e($wa_order) ?>" target="_blank" rel="noopener" class="float-btn float-wa" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
  <?php if ($phone): ?>
  <a href="tel:<?= e(preg_replace('/[^0-9+]/','',$phone)) ?>" class="float-btn float-call" aria-label="Call"><i class="fas fa-phone"></i></a>
  <?php endif; ?>
</div>

<!-- Lightbox markup (used by gallery) -->
<div class="lightbox" aria-hidden="true">
  <button class="lb-close" aria-label="Close">&times;</button>
  <button class="lb-nav lb-prev" aria-label="Previous">&#10094;</button>
  <img src="" alt="Gallery image">
  <button class="lb-nav lb-next" aria-label="Next">&#10095;</button>
</div>

<script src="<?= e(SITE_URL) ?>/assets/js/main.js"></script>
<?= $footer_custom ?>
</body>
</html>
