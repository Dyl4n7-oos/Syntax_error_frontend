<?php
$source = __DIR__ . '/../storage/app/public/products/';
$dest = __DIR__ . '/storage/products/';

if (!is_dir($dest)) {
    mkdir($dest, 0777, true);
}

$files = glob($source . '*.png');
foreach ($files as $file) {
    $filename = basename($file);
    copy($file, $dest . $filename);
    echo "Copied: $filename<br>";
}
echo "Done!";
?>