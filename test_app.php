<?php
// Simple test to check Laravel initialization
try {
    require_once 'vendor/autoload.php';
    $app = require_once 'bootstrap/app.php';

    // Test basic Laravel functionality
    $request = Illuminate\Http\Request::capture();
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

    echo "✓ Laravel core is working\n";
    echo "✓ Request can be captured\n";
    echo "✓ HTTP Kernel is accessible\n";

    // Test if we can access basic services
    try {
        $generalSetting = app('general_setting');
        echo "✓ General settings service is working\n";
    } catch (Exception $e) {
        echo "⚠ General settings error: " . $e->getMessage() . "\n";
    }

    echo "\nApplication should be accessible via web browser.\n";

} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
