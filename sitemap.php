<?php
/**
 * Dynamic XML sitemap.
 */
require_once __DIR__ . '/config.php';
header('Content-Type: application/xml; charset=utf-8');

$urls = [];

// Static pages
$static = ['index.php','about.php','menu.php','offers.php','gallery.php','book-table.php','blog.php','contact.php'];
foreach ($static as $s) {
    $urls[] = [
        'loc' => SITE_URL . '/' . $s,
        'priority' => $s === 'index.php' ? '1.0' : '0.8',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d'),
    ];
}

// Blog posts
$posts = $pdo->query("SELECT slug, COALESCE(updated_at, published_at, created_at) AS lm FROM blog_posts WHERE status = 'published'")->fetchAll();
foreach ($posts as $p) {
    $urls[] = [
        'loc' => SITE_URL . '/post.php?slug=' . rawurlencode($p['slug']),
        'priority' => '0.6',
        'changefreq' => 'monthly',
        'lastmod' => date('Y-m-d', strtotime($p['lm'] ?: 'now')),
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
    echo '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
    echo '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
    echo '    <priority>' . $u['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
