<?php
// Simple PHP frontend generator - serves the scraped site

// Set the content type
header('Content-Type: text/html; charset=UTF-8');

// Read and output the scraped HTML
echo file_get_contents('site/index.html');
?>