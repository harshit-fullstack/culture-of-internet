<?php
// Directory to scan
$directory = 'c:/xampp/htdocs/cultureofinternet';

// Get all files in the directory
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
$pages = [];

// Filter for .php files and remove the .php extension
foreach ($files as $file) {
    if ($file->getExtension() === 'php') {
        $relativePath = str_replace($directory . '/', '', $file->getPathname());
        $pages[] = strtolower(pathinfo($relativePath, PATHINFO_FILENAME)); // Remove .php extension
    }
}

// Path to the sitemap XML file
$sitemapFile = 'c:/xampp/htdocs/cultureofinternet/Sitemap.xml';
$sitemapLinks = [];

if (file_exists($sitemapFile)) {
    // Load the sitemap XML
    $sitemapContent = simplexml_load_file($sitemapFile);

    // Extract all <loc> elements from the sitemap
    foreach ($sitemapContent->url as $url) {
        $parsedUrl = parse_url((string)$url->loc);
        $path = trim($parsedUrl['path'], '/'); // Get the path and trim leading/trailing slashes
        $sitemapLinks[] = strtolower(pathinfo($path, PATHINFO_FILENAME)); // Remove .php extension if present
    }
} else {
    die("Sitemap file not found!");
}

// Compare sitemap links with actual files
$missingPages = array_diff($sitemapLinks, $pages);
$extraPages = array_diff($pages, $sitemapLinks);

// Output results
echo "Missing Pages (in sitemap but not in directory):\n";
print_r($missingPages);

echo "\nExtra Pages (in directory but not in sitemap):\n";
print_r($extraPages);
?>