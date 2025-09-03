<?php
// Script to update srcset attributes in HTML to use local paths

$html = file_get_contents('site/index.html');

// Replace all external image URLs in srcset attributes with local paths
$updatedHtml = preg_replace_callback(
    '/srcset="([^"]*)"/',
    function($matches) {
        $srcset = $matches[1];
        // Replace external URLs with local paths
        $updatedSrcset = preg_replace(
            '/https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/([^,\s]+)/',
            'site/$1',
            $srcset
        );
        return 'srcset="' . $updatedSrcset . '"';
    },
    $html
);

// Also update src attributes
$updatedHtml = preg_replace(
    '/src="https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/([^"]*\.jpg)"/',
    'src="site/$1"',
    $updatedHtml
);

// Also update data-lazy-src attributes
$updatedHtml = preg_replace(
    '/data-lazy-src="https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/([^"]*\.jpg)"/',
    'data-lazy-src="site/$1"',
    $updatedHtml
);

// Also update data-lazy-srcset attributes
$updatedHtml = preg_replace_callback(
    '/data-lazy-srcset="([^"]*)"/',
    function($matches) {
        $srcset = $matches[1];
        // Replace external URLs with local paths
        $updatedSrcset = preg_replace(
            '/https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/([^,\s]+)/',
            'site/$1',
            $srcset
        );
        return 'data-lazy-srcset="' . $updatedSrcset . '"';
    },
    $updatedHtml
);

// Save the updated HTML
file_put_contents('site/index.html', $updatedHtml);

echo "HTML file updated successfully!\n";
?>