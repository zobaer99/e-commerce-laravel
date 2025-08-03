<?php
// Test database connection with proper Laravel bootstrap
try {
    require_once 'vendor/autoload.php';
    $app = require_once 'bootstrap/app.php';

    // Bootstrap the application
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();

    // Test database connection
    $pdo = \Illuminate\Support\Facades\DB::connection()->getPdo();
    echo "✓ Database connection successful\n";

    // Test if general_settings table exists
    $tables = \Illuminate\Support\Facades\DB::select("SHOW TABLES LIKE 'general_settings'");
    if (count($tables) > 0) {
        echo "✓ general_settings table exists\n";

        // Test if there's data in the table
        $count = \Illuminate\Support\Facades\DB::table('general_settings')->count();
        echo "✓ general_settings table has {$count} records\n";

        if ($count > 0) {
            $setting = \Illuminate\Support\Facades\DB::table('general_settings')->first();
            echo "✓ Sample setting ID: {$setting->id}\n";
        }
    } else {
        echo "✗ general_settings table does not exist\n";
    }

} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
