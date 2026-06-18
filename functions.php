<?php
/**
 * Shared helper functions.
 * Premium Rebrandable Restaurant Website
 */

// ---------------------------------------------------------------------------
// Output escaping
// ---------------------------------------------------------------------------
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// ---------------------------------------------------------------------------
// Redirect helper
// ---------------------------------------------------------------------------
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// ---------------------------------------------------------------------------
// Site settings (key/value store) - cached per request
// ---------------------------------------------------------------------------
function load_settings(PDO $pdo): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    try {
        $stmt = $pdo->query('SELECT setting_key, setting_value FROM site_settings');
        foreach ($stmt->fetchAll() as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    } catch (PDOException $e) {
        $cache = [];
    }
    return $cache;
}

/**
 * Get a single setting value with a fallback default.
 */
function setting(string $key, string $default = ''): string
{
    global $pdo;
    $settings = load_settings($pdo);
    return isset($settings[$key]) && $settings[$key] !== '' ? $settings[$key] : $default;
}

/**
 * Persist (insert or update) a setting.
 */
function save_setting(PDO $pdo, string $key, string $value): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v)
         ON DUPLICATE KEY UPDATE setting_value = :v2'
    );
    $stmt->execute([':k' => $key, ':v' => $value, ':v2' => $value]);
}

// ---------------------------------------------------------------------------
// SEO settings per page
// ---------------------------------------------------------------------------
function get_seo(PDO $pdo, string $pageKey): array
{
    $stmt = $pdo->prepare('SELECT * FROM seo_settings WHERE page_key = :k LIMIT 1');
    $stmt->execute([':k' => $pageKey]);
    $row = $stmt->fetch();
    return $row ?: [];
}

// ---------------------------------------------------------------------------
// CSRF protection
// ---------------------------------------------------------------------------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function require_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
        http_response_code(419);
        die('Invalid or expired form token. Please go back and try again.');
    }
}

// ---------------------------------------------------------------------------
// Admin authentication guard
// ---------------------------------------------------------------------------
function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

// ---------------------------------------------------------------------------
// Flash messages
// ---------------------------------------------------------------------------
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

// ---------------------------------------------------------------------------
// Slug generator
// ---------------------------------------------------------------------------
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . substr(md5((string) microtime(true)), 0, 6);
}

// ---------------------------------------------------------------------------
// Secure image upload
// Returns the stored filename (relative to /uploads) or null.
// ---------------------------------------------------------------------------
function upload_image(string $field, ?string &$error = null): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$field];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload failed (error code ' . $file['error'] . ').';
        return null;
    }

    // Max 5 MB
    if ($file['size'] > 5 * 1024 * 1024) {
        $error = 'Image is too large. Maximum size is 5 MB.';
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        $error = 'Only JPG, PNG, WEBP and GIF images are allowed.';
        return null;
    }

    // Verify it is really an image
    if (@getimagesize($file['tmp_name']) === false) {
        $error = 'Uploaded file is not a valid image.';
        return null;
    }

    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0755, true);
    }

    $ext      = $allowed[$mime];
    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest     = UPLOAD_DIR . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $error = 'Could not save the uploaded file.';
        return null;
    }

    return $filename;
}

/**
 * Build a usable image URL. Accepts a stored filename, a full URL, or empty.
 */
function image_url(?string $value, string $fallback = ''): string
{
    if (empty($value)) {
        return $fallback;
    }
    if (preg_match('#^https?://#i', $value)) {
        return $value;
    }
    return UPLOAD_URL . '/' . ltrim($value, '/');
}

// ---------------------------------------------------------------------------
// WhatsApp link builder
// ---------------------------------------------------------------------------
function whatsapp_link(string $number, string $message = ''): string
{
    $number = preg_replace('/[^0-9]/', '', $number);
    $url = 'https://wa.me/' . $number;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

// ---------------------------------------------------------------------------
// Format currency (uses currency_symbol setting)
// ---------------------------------------------------------------------------
function money($amount): string
{
    $symbol = setting('currency_symbol', '₹');
    return $symbol . number_format((float) $amount, 0);
}

// ---------------------------------------------------------------------------
// Short text excerpt
// ---------------------------------------------------------------------------
function excerpt(string $text, int $words = 28): string
{
    $text = trim(strip_tags($text));
    $parts = preg_split('/\s+/', $text);
    if (count($parts) <= $words) {
        return $text;
    }
    return implode(' ', array_slice($parts, 0, $words)) . '…';
}

// ---------------------------------------------------------------------------
// Simple input sanitiser for plain-text fields
// ---------------------------------------------------------------------------
function clean(string $value): string
{
    return trim(filter_var($value, FILTER_UNSAFE_RAW, FILTER_FLAG_NO_ENCODE_QUOTES));
}
