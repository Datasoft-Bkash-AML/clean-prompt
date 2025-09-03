<?php
// fix_remaining_images.php - Fix remaining external image references

$html = file_get_contents('site/index.html');

// 1. Fix srcset attributes missing site/ prefix
$html = preg_replace_callback(
    '/srcset="([^"]*?)(\d+)-(\d+x\d+)\.jpg([^"]*?)"/',
    function($matches) {
        $before = $matches[1];
        $number = $matches[2];
        $size = $matches[3];
        $after = $matches[4];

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

// 2. Fix data-lazy-srcset attributes missing site/ prefix
$html = preg_replace_callback(
    '/data-lazy-srcset="([^"]*?)(\d+)-(\d+x\d+)\.jpg([^"]*?)"/',
    function($matches) {
        $before = $matches[1];
        $number = $matches[2];
        $size = $matches[3];
        $after = $matches[4];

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

// 3. Fix external URLs in JSON data for product variations
$html = preg_replace_callback(
    '/"srcset":"([^"]*?)https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"/',
    function($matches) {
        $before = $matches[1];
        $year = $matches[2];
        $after = $matches[3];

        return '"srcset":"' . $before . 'site/' . $year . '/' . $after . '"';
    },
    $html
);

// 4. Fix other external image URLs in JSON data
$jsonReplacements = [
    '"src":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"src":"site/$1/$2"',
    '"url":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"url":"site/$1/$2"',
    '"full_src":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"full_src":"site/$1/$2"',
    '"gallery_thumbnail_src":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"gallery_thumbnail_src":"site/$1/$2"',
    '"thumb_src":"https:\/\/demos\.reytheme\.com\/san-francisco\/wp-content\/uploads\/sites\/24\/2022\/(\d{2})\/([^"]*?)"' => '"thumb_src":"site/$1/$2"',
];

foreach ($jsonReplacements as $pattern => $replacement) {
    $html = preg_replace('/' . $pattern . '/', $replacement, $html);
}

file_put_contents('site/index.html', $html);
echo "Remaining image references fixed successfully!\n";
?>