<?php
// Test script to verify asset paths work correctly

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create a mock request for localhost (XAMPP)
$request1 = Illuminate\Http\Request::create('http://localhost/bengalic/admin/login');
$app->instance('request', $request1);

echo "=== Testing XAMPP/Apache (localhost/bengalic) ===\n";
echo "Host: " . $request1->getHttpHost() . "\n";
echo "asset_path('backend/css/style.css'): " . asset_path('backend/css/style.css') . "\n";
echo "asset_path('public/backend/css/style.css'): " . asset_path('public/backend/css/style.css') . "\n";
echo "\n";

// Create a mock request for artisan serve
$request2 = Illuminate\Http\Request::create('http://127.0.0.1:8001/admin/login');
$app->instance('request', $request2);

echo "=== Testing Artisan Serve (127.0.0.1:8001) ===\n";
echo "Host: " . $request2->getHttpHost() . "\n";
echo "asset_path('backend/css/style.css'): " . asset_path('backend/css/style.css') . "\n";
echo "asset_path('public/backend/css/style.css'): " . asset_path('public/backend/css/style.css') . "\n";
echo "\n";

echo "Test completed!\n";
