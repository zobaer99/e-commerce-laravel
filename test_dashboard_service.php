<?php
// Test script for dashboard_setup service
require_once 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $dashboardSetup = app('dashboard_setup');
    echo "Dashboard setup service is working!\n";
    echo "Total records: " . $dashboardSetup->count() . "\n";

    $productCard = $dashboardSetup->where('type', 'total_product_card')->first();
    echo "Product card setting: " . json_encode($productCard) . "\n";

    echo "Service is ready!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
