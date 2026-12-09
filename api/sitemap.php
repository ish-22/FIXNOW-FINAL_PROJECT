<?php
require_once __DIR__ . '/../config/constant.php';

header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: public, max-age=3600');

$base = 'https://fixnow-web-ruddy.vercel.app';
$today = gmdate('Y-m-d');
$pages = [
    '/' => ['weekly', '1.0'],
    '/services.php' => ['weekly', '0.9'],
    '/vendors.php' => ['daily', '0.9'],
    '/offers.php' => ['weekly', '0.7'],
    '/dailyHacks.php' => ['weekly', '0.7'],
    '/about.php' => ['monthly', '0.6'],
    '/contact.php' => ['monthly', '0.6'],
    '/faq.php' => ['monthly', '0.6'],
    '/privacy_policy.php' => ['yearly', '0.3'],
    '/terms_of_service.php' => ['yearly', '0.3'],
];

$vendors = [];
if (isset($conn) && $conn instanceof mysqli) {
    $result = $conn->query("SELECT id FROM tbl_service_providers WHERE status = 'Confirmed' ORDER BY id DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $vendors[] = intval($row['id']);
        }
        $result->free();
    }
}

$xml = new XMLWriter();
$xml->openMemory();
$xml->setIndent(true);
$xml->startDocument('1.0', 'UTF-8');
$xml->startElement('urlset');
$xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

foreach ($pages as $path => $settings) {
    $xml->startElement('url');
    $xml->writeElement('loc', $base . $path);
    $xml->writeElement('lastmod', $today);
    $xml->writeElement('changefreq', $settings[0]);
    $xml->writeElement('priority', $settings[1]);
    $xml->endElement();
}

foreach ($vendors as $vendor_id) {
    $xml->startElement('url');
    $xml->writeElement('loc', $base . '/vendors-details.php?vendor_id=' . rawurlencode((string) $vendor_id));
    $xml->writeElement('lastmod', $today);
    $xml->writeElement('changefreq', 'weekly');
    $xml->writeElement('priority', '0.8');
    $xml->endElement();
}

$xml->endElement();
$xml->endDocument();
echo $xml->outputMemory();
