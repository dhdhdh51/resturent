<?php
/**
 * Dynamic robots.txt
 */
require_once __DIR__ . '/config.php';
header('Content-Type: text/plain; charset=utf-8');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /uploads/tmp/\n";
echo "\n";
echo "Sitemap: " . SITE_URL . "/sitemap.php\n";
