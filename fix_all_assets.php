<?php
// Comprehensive script to fix ALL asset issues in blade templates

require_once 'vendor/autoload.php';

function fixAllAssetIssues($directory) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    $fixed = 0;
    $filesList = [];

    foreach ($iterator as $file) {
        if ($file->isFile() && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($file);
            $originalContent = $content;

            // Fix asset(asset_path(...)) pattern - remove redundant asset() wrapper
            $content = preg_replace('/asset\(asset_path\(([^)]+)\)\)/', 'asset_path($1)', $content);

            // Fix url(asset_path(...)) pattern - remove redundant url() wrapper
            $content = preg_replace('/url\(asset_path\(([^)]+)\)\)/', 'asset_path($1)', $content);

            if ($content !== $originalContent) {
                file_put_contents($file, $content);
                $filesList[] = $file->getPathname();
                $fixed++;
            }
        }
    }

    return [$fixed, $filesList];
}

echo "Starting comprehensive asset fix...\n";

$directories = [
    'resources/views'
];

$totalFixed = 0;
$allFiles = [];

foreach ($directories as $dir) {
    if (is_dir($dir)) {
        echo "Processing directory: $dir\n";
        [$fixed, $filesList] = fixAllAssetIssues($dir);
        echo "Fixed $fixed files in $dir\n";
        $totalFixed += $fixed;
        $allFiles = array_merge($allFiles, $filesList);
    }
}

echo "\nFixed files list:\n";
foreach ($allFiles as $file) {
    echo "- $file\n";
}

echo "\nTotal files fixed: $totalFixed\n";
echo "Comprehensive asset fix completed!\n";
