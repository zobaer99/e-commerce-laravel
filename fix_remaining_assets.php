<?php
// Script to fix remaining asset issues in blade templates

require_once 'vendor/autoload.php';

function fixRemainingAssetIssues($directory) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    $fixed = 0;
    foreach ($iterator as $file) {
        if ($file->isFile() && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($file);
            $originalContent = $content;

            // Fix url(asset_path(...)) pattern - remove redundant url() wrapper
            $content = preg_replace('/url\(asset_path\(([^)]+)\)\)/', 'asset_path($1)', $content);

            // Fix asset(asset_path(...)) pattern - remove redundant asset() wrapper
            $content = preg_replace('/asset\(\s*asset_path\(([^)]+)\)\s*\)/', 'asset_path($1)', $content);

            if ($content !== $originalContent) {
                file_put_contents($file, $content);
                echo "Fixed: " . $file . "\n";
                $fixed++;
            }
        }
    }
    return $fixed;
}

echo "Starting remaining asset issues fix...\n";

$directories = [
    'resources/views'
];

$totalFixed = 0;
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        echo "Processing directory: $dir\n";
        $fixed = fixRemainingAssetIssues($dir);
        echo "Fixed $fixed files in $dir\n";
        $totalFixed += $fixed;
    }
}

echo "\nTotal files fixed: $totalFixed\n";
echo "Asset issues fix completed!\n";
