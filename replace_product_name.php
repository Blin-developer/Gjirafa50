<?php
$dir = new RecursiveDirectoryIterator(__DIR__ . '/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

foreach ($files as $file) {
    $path = $file[0];
    if (strpos($path, 'admin') !== false || strpos($path, 'edit.blade.php') !== false || strpos($path, 'create.blade.php') !== false) {
        continue;
    }
    
    $content = file_get_contents($path);
    $updated = str_replace('$product->name', '$product->translated_name', $content);
    if ($content !== $updated) {
        file_put_contents($path, $updated);
        echo "Updated product name in: $path\n";
    }
}
