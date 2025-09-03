<?php
// Simple web scraper to download frontend from https://demos.reytheme.com/san-francisco/

$url = 'https://demos.reytheme.com/san-francisco/';

// Create directory for the site
$siteDir = 'site';
if (!is_dir($siteDir)) {
    mkdir($siteDir, 0755, true);
}

// Function to download file
function downloadFile($url, $path) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $data = curl_exec($ch);
    curl_close($ch);
    file_put_contents($path, $data);
}

// Download homepage
downloadFile($url, $siteDir . '/index.html');

// Read the HTML
$html = file_get_contents($siteDir . '/index.html');

// Parse for CSS, JS, images
$dom = new DOMDocument();
@$dom->loadHTML($html);
$xpath = new DOMXPath($dom);

// Download CSS
$cssLinks = $xpath->query('//link[@rel="stylesheet"]/@href');
foreach ($cssLinks as $link) {
    $href = $link->nodeValue;
    if (strpos($href, 'http') !== 0) {
        $href = $url . $href;
    }
    $filename = basename(parse_url($href, PHP_URL_PATH));
    downloadFile($href, $siteDir . '/' . $filename);
    // Update link in HTML
    $html = str_replace($link->nodeValue, 'site/' . $filename, $html);
}

// Download JS
$jsLinks = $xpath->query('//script/@src');
foreach ($jsLinks as $link) {
    $src = $link->nodeValue;
    if ($src && strpos($src, 'http') !== 0) {
        $src = $url . $src;
    }
    if ($src) {
        $filename = basename(parse_url($src, PHP_URL_PATH));
        downloadFile($src, $siteDir . '/' . $filename);
        // Update link in HTML
        $html = str_replace($link->nodeValue, 'site/' . $filename, $html);
    }
}

// Download images
$imgLinks = $xpath->query('//img/@src');
foreach ($imgLinks as $link) {
    $src = $link->nodeValue;
    if (strpos($src, 'http') !== 0) {
        $src = $url . $src;
    }
    $filename = basename(parse_url($src, PHP_URL_PATH));
    downloadFile($src, $siteDir . '/' . $filename);
    // Update link in HTML
    $html = str_replace($link->nodeValue, 'site/' . $filename, $html);
}

// Save updated HTML
file_put_contents($siteDir . '/index.html', $html);

echo "Frontend scraped and saved to $siteDir\n";
?>