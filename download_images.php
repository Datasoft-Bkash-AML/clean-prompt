<?php
// Script to download missing image sizes for srcset attributes

$baseUrl = 'https://demos.reytheme.com/san-francisco/wp-content/uploads/sites/24/2022/';
$localDir = __DIR__ . '/site/';

// Read the HTML file
$html = file_get_contents('site/index.html');

// Extract all srcset attributes
preg_match_all('/srcset="([^"]*)"/', $html, $srcsetMatches);

$allUrls = [];

foreach ($srcsetMatches[1] as $srcset) {
    // Split by comma and extract URLs
    $sources = explode(',', $srcset);
    foreach ($sources as $source) {
        $source = trim($source);
        // Remove width descriptor (e.g., " 330w")
        $url = preg_replace('/\s+\d+w$/', '', $source);
        if (strpos($url, 'https://demos.reytheme.com/san-francisco/wp-content/uploads/sites/24/2022/') === 0) {
            $allUrls[] = $url;
        }
    }
}

// Also extract src attributes
preg_match_all('/src="([^"]*\.jpg)"/', $html, $srcMatches);
foreach ($srcMatches[1] as $url) {
    if (strpos($url, 'https://demos.reytheme.com/san-francisco/wp-content/uploads/sites/24/2022/') === 0) {
        $allUrls[] = $url;
    }
}

$imageUrls = array_unique($allUrls);

echo "Found " . count($imageUrls) . " unique image URLs to download\n";

foreach ($imageUrls as $url) {
    // Extract the relative path
    $relativePath = str_replace($baseUrl, '', $url);

    // Create local path
    $localPath = $localDir . $relativePath;

    // Create directory if it doesn't exist
    $dir = dirname($localPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    // Download the image if it doesn't exist
    if (!file_exists($localPath)) {
        echo "Downloading: $url\n";
        $imageData = file_get_contents($url);
        if ($imageData !== false) {
            file_put_contents($localPath, $imageData);
            echo "Saved to: $localPath\n";
        } else {
            echo "Failed to download: $url\n";
        }
    } else {
        echo "Already exists: $localPath\n";
    }
}

echo "Download complete!\n";
?>