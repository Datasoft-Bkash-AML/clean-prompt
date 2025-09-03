<?php
// fix_remaining_issues.php - Fix all remaining external references and duplicated prefixes

$html = file_get_contents('site/index.html');

// 1. Fix duplicated site/ prefixes in srcset and data-lazy-srcset
$html = preg_replace('/site\/site\/(\d{2}\/)/', 'site/$1', $html);
$html = preg_replace('/site\/site\/site\/(\d{2}\/)/', 'site/$1', $html);

// 2. Fix missing site/ prefix for images in srcset (like "2-936x1024.jpg")
$html = preg_replace_callback(
    '/srcset="([^"]*?)(\d+)-(\d+x\d+)\.jpg([^"]*?)"/',
    function($matches) {
        $before = $matches[1];
        $number = $matches[2];
        $size = $matches[3];
        $after = $matches[4];

        // Skip if already has site/ prefix
        if (strpos($before, 'site/') !== false) {
            return $matches[0];
        }

        // Determine the year directory based on the number
        $year = '02'; // default
        if ($number >= 10 && $number <= 99) {
            $year = '02';
        } elseif ($number >= 100) {
            $year = '05';
        }

        return 'srcset="' . $before . 'site/' . $year . '/' . $number . '-' . $size . '.jpg' . $after . '"';
    },
    $html
);

// 3. Fix missing site/ prefix for images in data-lazy-srcset
$html = preg_replace_callback(
    '/data-lazy-srcset="([^"]*?)(\d+)-(\d+x\d+)\.jpg([^"]*?)"/',
    function($matches) {
        $before = $matches[1];
        $number = $matches[2];
        $size = $matches[3];
        $after = $matches[4];

        // Skip if already has site/ prefix
        if (strpos($before, 'site/') !== false) {
            return $matches[0];
        }

        // Determine the year directory based on the number
        $year = '02'; // default
        if ($number >= 10 && $number <= 99) {
            $year = '02';
        } elseif ($number >= 100) {
            $year = '05';
        }

        return 'data-lazy-srcset="' . $before . 'site/' . $year . '/' . $number . '-' . $size . '.jpg' . $after . '"';
    },
    $html
);

// 4. Fix external URLs in JSON data for product variations
$jsonReplacements = [
    '"src":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"src":"site/$1/$2"',
    '"url":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"url":"site/$1/$2"',
    '"full_src":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"full_src":"site/$1/$2"',
    '"gallery_thumbnail_src":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"gallery_thumbnail_src":"site/$1/$2"',
    '"thumb_src":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"thumb_src":"site/$1/$2"',
    '"srcset":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"srcset":"site/$1/$2"',
];

foreach ($jsonReplacements as $pattern => $replacement) {
    $html = preg_replace('/' . $pattern . '/', $replacement, $html);
}

// 5. Fix duplicated prefixes in category images
$html = preg_replace('/site\/(\d{2})\/image_site\/(\d{2})\/site\/(\d{2})\//', 'site/$1/image_', $html);
$html = preg_replace('/site\/(\d{2})\/image_site\/(\d{2})\//', 'site/$1/image_', $html);

file_put_contents('site/index.html', $html);
echo "All remaining image reference issues fixed successfully!\n";
?>