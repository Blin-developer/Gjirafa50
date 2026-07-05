<?php
$dir = new RecursiveDirectoryIterator(__DIR__ . '/app/Http/Controllers');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);

$replacements = [
    "'Duhet të kyçesh ose të regjistrohesh për të shtuar produkte në shportë. 🛍️'" => "__('Duhet të kyçesh ose të regjistrohesh për të shtuar produkte në shportë. 🛍️')",
    "'Duhet të kyçesh për të ndryshuar sasinë në shportë.'" => "__('Duhet të kyçesh për të ndryshuar sasinë në shportë.')",
    "'Duhet të kyçesh për të menaxhuar shportën.'" => "__('Duhet të kyçesh për të menaxhuar shportën.')",
    "'Duhet të kyçesh ose të regjistrohesh për të ruajtur produkte në të preferuara. ❤️'" => "__('Duhet të kyçesh ose të regjistrohesh për të ruajtur produkte në të preferuara. ❤️')",
    "'Duhet të kyçesh për të menaxhuar listën e preferencave.'" => "__('Duhet të kyçesh për të menaxhuar listën e preferencave.')"
];

foreach ($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    $original = $content;
    foreach ($replacements as $search => $replace) {
        $content = str_replace($search, $replace, $content);
    }
    
    if ($content !== $original) {
        file_put_contents($path, $content);
        echo "Updated Controller: $path\n";
    }
}
echo "Done controllers.\n";
