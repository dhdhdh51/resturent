<?php
$page_title = 'Site Settings';
require_once __DIR__ . '/includes/admin-header.php';

// All editable text settings
$textKeys = [
    'restaurant_name','tagline','currency_symbol',
    'hero_heading','hero_subheading','about_content',
    'whatsapp_number','phone_number','email','address','opening_hours',
    'instagram_link','facebook_link','youtube_link','footer_text',
    'google_analytics','search_console','facebook_pixel',
    'default_meta_title','default_meta_description','default_meta_keywords',
    'map_embed',
];
$colorKeys = ['primary_color','secondary_color','button_color','accent_cream'];
$imageKeys = ['logo','favicon','hero_image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    foreach ($textKeys as $k) {
        if (isset($_POST[$k])) save_setting($pdo, $k, trim($_POST[$k]));
    }
    foreach ($colorKeys as $k) {
        if (isset($_POST[$k])) save_setting($pdo, $k, trim($_POST[$k]));
    }
    // Images
    foreach ($imageKeys as $k) {
        $err = null;
        $file = upload_image($k, $err);
        if ($file) {
            save_setting($pdo, $k, $file);
        } elseif ($err) {
            set_flash('error', ucfirst(str_replace('_',' ',$k)) . ': ' . $err);
        }
        // Remove image checkbox
        if (!empty($_POST['remove_' . $k])) {
            save_setting($pdo, $k, '');
        }
    }

    set_flash('success', 'Settings saved successfully.');
    redirect(SITE_URL . '/admin/settings.php');
}

$s = function (string $k, string $d = '') { return setting($k, $d); };
?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="card">
    <div class="card-head"><h2><i class="fas fa-store"></i> Branding</h2>
      <button class="btn btn-primary btn-sm" type="submit"><i class="fas fa-save"></i> Save All Settings</button>
    </div>
    <div class="card-body">
      <div class="form-row">
        <div class="field"><label>Restaurant Name</label><input name="restaurant_name" value="<?= e($s('restaurant_name')) ?>"></div>
        <div class="field"><label>Tagline</label><input name="tagline" value="<?= e($s('tagline')) ?>"></div>
      </div>
      <div class="form-row-3">
        <div class="field"><label>Logo <span class="hint">(jpg, png, webp)</span></label>
          <input type="file" name="logo" accept="image/*" data-preview="#pv_logo">
          <div class="thumb-preview" id="pv_logo"><?php if($s('logo')): ?><img src="<?= e(image_url($s('logo'))) ?>"><?php endif; ?></div>
          <?php if($s('logo')): ?><label class="checkbox" style="margin-top:8px"><input type="checkbox" name="remove_logo" value="1"> Remove logo</label><?php endif; ?>
        </div>
        <div class="field"><label>Favicon</label>
          <input type="file" name="favicon" accept="image/*" data-preview="#pv_fav">
          <div class="thumb-preview" id="pv_fav"><?php if($s('favicon')): ?><img src="<?= e(image_url($s('favicon'))) ?>"><?php endif; ?></div>
          <?php if($s('favicon')): ?><label class="checkbox" style="margin-top:8px"><input type="checkbox" name="remove_favicon" value="1"> Remove favicon</label><?php endif; ?>
        </div>
        <div class="field"><label>Currency Symbol</label><input name="currency_symbol" value="<?= e($s('currency_symbol','₹')) ?>" style="max-width:120px"></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2><i class="fas fa-palette"></i> Theme Colors</h2></div>
    <div class="card-body">
      <div class="form-row-3">
        <div class="field"><label>Primary (dark) Color</label>
          <div class="color-field"><input type="color" name="primary_color" value="<?= e($s('primary_color','#1a1a1a')) ?>" oninput="this.nextElementSibling.value=this.value"><input type="text" value="<?= e($s('primary_color','#1a1a1a')) ?>" oninput="this.previousElementSibling.value=this.value" name="primary_color_txt" onchange="this.previousElementSibling.value=this.value"></div>
        </div>
        <div class="field"><label>Secondary (gold) Color</label>
          <div class="color-field"><input type="color" name="secondary_color" value="<?= e($s('secondary_color','#f5a623')) ?>" oninput="this.nextElementSibling.value=this.value"><input type="text" value="<?= e($s('secondary_color','#f5a623')) ?>" oninput="this.previousElementSibling.value=this.value"></div>
        </div>
        <div class="field"><label>Button (orange) Color</label>
          <div class="color-field"><input type="color" name="button_color" value="<?= e($s('button_color','#ff6b1a')) ?>" oninput="this.nextElementSibling.value=this.value"><input type="text" value="<?= e($s('button_color','#ff6b1a')) ?>" oninput="this.previousElementSibling.value=this.value"></div>
        </div>
      </div>
      <div class="field" style="max-width:340px"><label>Cream / Light Section Color</label>
        <div class="color-field"><input type="color" name="accent_cream" value="<?= e($s('accent_cream','#fff8ec')) ?>" oninput="this.nextElementSibling.value=this.value"><input type="text" value="<?= e($s('accent_cream','#fff8ec')) ?>" oninput="this.previousElementSibling.value=this.value"></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2><i class="fas fa-image"></i> Hero Section</h2></div>
    <div class="card-body">
      <div class="field"><label>Hero Heading</label><input name="hero_heading" value="<?= e($s('hero_heading')) ?>"></div>
      <div class="field"><label>Hero Subheading</label><textarea name="hero_subheading"><?= e($s('hero_subheading')) ?></textarea></div>
      <div class="field"><label>Hero Background Image</label>
        <input type="file" name="hero_image" accept="image/*" data-preview="#pv_hero">
        <div class="thumb-preview" id="pv_hero" style="max-width:300px"><?php if($s('hero_image')): ?><img src="<?= e(image_url($s('hero_image'))) ?>"><?php endif; ?></div>
        <?php if($s('hero_image')): ?><label class="checkbox" style="margin-top:8px"><input type="checkbox" name="remove_hero_image" value="1"> Remove hero image (use default)</label><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2><i class="fas fa-circle-info"></i> About Content</h2></div>
    <div class="card-body">
      <div class="field"><label>About Text</label><textarea name="about_content" style="min-height:140px"><?= e($s('about_content')) ?></textarea></div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2><i class="fas fa-address-book"></i> Contact &amp; Social</h2></div>
    <div class="card-body">
      <div class="form-row">
        <div class="field"><label>WhatsApp Number <span class="hint">(with country code, digits only e.g. 919999999999)</span></label><input name="whatsapp_number" value="<?= e($s('whatsapp_number')) ?>"></div>
        <div class="field"><label>Phone Number</label><input name="phone_number" value="<?= e($s('phone_number')) ?>"></div>
      </div>
      <div class="form-row">
        <div class="field"><label>Email</label><input name="email" value="<?= e($s('email')) ?>"></div>
        <div class="field"><label>Opening Hours</label><input name="opening_hours" value="<?= e($s('opening_hours')) ?>"></div>
      </div>
      <div class="field"><label>Address</label><input name="address" value="<?= e($s('address')) ?>"></div>
      <div class="form-row-3">
        <div class="field"><label>Instagram Link</label><input name="instagram_link" value="<?= e($s('instagram_link')) ?>"></div>
        <div class="field"><label>Facebook Link</label><input name="facebook_link" value="<?= e($s('facebook_link')) ?>"></div>
        <div class="field"><label>YouTube Link</label><input name="youtube_link" value="<?= e($s('youtube_link')) ?>"></div>
      </div>
      <div class="field"><label>Google Map Embed Code <span class="hint">(paste the full &lt;iframe&gt; from Google Maps)</span></label><textarea name="map_embed"><?= e($s('map_embed')) ?></textarea></div>
      <div class="field"><label>Footer Text</label><input name="footer_text" value="<?= e($s('footer_text')) ?>"></div>
    </div>
  </div>

  <div class="card">
    <div class="card-head"><h2><i class="fas fa-code"></i> Tracking &amp; Default SEO</h2></div>
    <div class="card-body">
      <div class="form-row-3">
        <div class="field"><label>Google Analytics ID <span class="hint">(e.g. G-XXXXXXX)</span></label><input name="google_analytics" value="<?= e($s('google_analytics')) ?>"></div>
        <div class="field"><label>Search Console Verification</label><input name="search_console" value="<?= e($s('search_console')) ?>"></div>
        <div class="field"><label>Facebook Pixel ID</label><input name="facebook_pixel" value="<?= e($s('facebook_pixel')) ?>"></div>
      </div>
      <div class="field"><label>Default Meta Title</label><input name="default_meta_title" value="<?= e($s('default_meta_title')) ?>"></div>
      <div class="field"><label>Default Meta Description</label><textarea name="default_meta_description"><?= e($s('default_meta_description')) ?></textarea></div>
      <div class="field"><label>Default Meta Keywords</label><input name="default_meta_keywords" value="<?= e($s('default_meta_keywords')) ?>"></div>
    </div>
  </div>

  <button class="btn btn-primary btn-block" type="submit"><i class="fas fa-save"></i> Save All Settings</button>
</form>

<script>
// keep color text inputs without separate names from being submitted as duplicates:
// sync the hex text field for primary into the color input on submit
document.querySelector('form').addEventListener('submit',function(){
  document.querySelectorAll('.color-field').forEach(function(cf){
    var color=cf.querySelector('input[type=color]'),txt=cf.querySelector('input[type=text]');
    if(color&&txt&&/^#[0-9a-fA-F]{3,8}$/.test(txt.value))color.value=txt.value;
  });
});
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
