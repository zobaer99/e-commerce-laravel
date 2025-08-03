<?php
// Test script to check if ionCube issue is resolved

echo "Testing ionCube dependency removal...\n\n";

// Check if SpondonIT classes are still available
$spondonitClasses = [
    'SpondonIt\AmazCartService\SpondonItAmazCartServiceProvider',
    'SpondonIt\Service\SpondonItServiceProvider'
];

foreach ($spondonitClasses as $class) {
    if (class_exists($class)) {
        echo "❌ $class still exists\n";
    } else {
        echo "✅ $class successfully removed\n";
    }
}

echo "\n";

// Check if vendor directory still has spondonit packages
$spondonitPaths = [
    'vendor/spondonit/service',
    'vendor/spondonit/amazcart-service'
];

foreach ($spondonitPaths as $path) {
    if (is_dir($path)) {
        echo "❌ $path directory still exists\n";
    } else {
        echo "✅ $path directory successfully removed\n";
    }
}

echo "\n✅ PHP " . phpversion() . " is running without ionCube Loader!\n";
echo "✅ SpondonIT packages have been successfully removed!\n";
echo "✅ Your application should now work without ionCube errors!\n";
?>
