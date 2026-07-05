<?php
$dir = new RecursiveDirectoryIterator(__DIR__ . '/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

$words = [];
foreach ($files as $file) {
    $path = $file[0];
    // Exclude admin pages? User said "across the entire site without exceptions", so maybe include them.
    $content = file_get_contents($path);
    
    // Extract text between > and <
    preg_match_all('/>([^<{}]+)</', $content, $matches);
    if (!empty($matches[1])) {
        foreach ($matches[1] as $match) {
            $text = trim($match);
            if (strlen($text) > 1 && preg_match('/[a-zA-Z]/', $text) && strpos($text, '@') === false && strpos($text, '__(') === false) {
                // Ignore script tags
                if (strpos($content, ">$match<") !== false) {
                    $words[] = $text;
                }
            }
        }
    }
    
    // Extract placeholders
    preg_match_all('/placeholder="([^"]+)"/', $content, $matches);
    if (!empty($matches[1])) {
        foreach ($matches[1] as $match) {
            $text = trim($match);
            if (strlen($text) > 1 && strpos($text, '__(') === false) {
                $words[] = $text;
            }
        }
    }
}

$words = array_unique($words);
$words = array_values($words);
sort($words);
file_put_contents('untranslated.json', json_encode($words, JSON_PRETTY_PRINT));
echo "Found " . count($words) . " words.\n";
