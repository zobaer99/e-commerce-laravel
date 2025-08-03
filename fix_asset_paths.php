<?php
// Script to fix all double asset() calls in blade templates

require_once 'vendor/autoload.php';

function fixAssetPaths($directory) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    $fixed = 0;
    foreach ($iterator as $file) {
        if ($file->isFile() && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($file);
            $originalContent = $content;

            // Fix asset(asset_path(...)) pattern
            $content = preg_replace('/asset\(asset_path\(([^)]+)\)\)/', 'asset_path($1)', $content);

            if ($content !== $originalContent) {
                file_put_contents($file, $content);
                echo "Fixed: " . $file . "\n";
                $fixed++;
            }
        }
    }
    return $fixed;
}

echo "Starting asset path fix...\n";

$directories = [
    'resources/views/backEnd',
    'resources/views/frontend',
    'resources/views/layouts',
    'resources/views/errors',
    'resources/views/vendor'
];

$totalFixed = 0;
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        echo "Processing directory: $dir\n";
        $fixed = fixAssetPaths($dir);
        echo "Fixed $fixed files in $dir\n";
        $totalFixed += $fixed;
    }
}

echo "\nTotal files fixed: $totalFixed\n";
echo "Asset path fix completed!\n";
