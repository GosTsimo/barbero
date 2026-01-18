<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=========================================\n";
echo "Testing Portfolio Upload Endpoint\n";
echo "=========================================\n\n";

try {
    // Get a barber ID (let's use ID 1)
    $barberId = 1;
    echo "1. Testing with barber ID: " . $barberId . "\n";
    
    // Create a test base64 image
    echo "2. Creating test base64 image:\n";
    $imageData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $base64Image = 'data:image/png;base64,' . base64_encode($imageData);
    echo "   ✓ Base64 image created (length: " . strlen($base64Image) . ")\n";
    
    // Simulate the storePortfolio request
    echo "3. Testing portfolio upload:\n";
    
    // Get the controller
    $controller = app('App\Http\Controllers\BarberController');
    
    // Create a proper StorePortfolioRequest
    $request = app('App\Http\Requests\StorePortfolioRequest');
    $request->setMethod('POST');
    $request->replace([
        'title' => 'Test Portfolio',
        'description' => 'Test portfolio description',
        'main_image' => $base64Image,
        'portfolio_images' => [$base64Image, $base64Image],
    ]);
    
    // Manually authorize the request
    $request->setUserResolver(function () use ($barberId) {
        // Get or create user with the barber ID
        return DB::table('users')->find($barberId) ?: (object)['id' => $barberId];
    });
    
    // Call the method (barberId first, then request)
    $result = $controller->storePortfolio($barberId, $request);
    
    if ($result->status() === 201) {
        echo "   ✓ Portfolio created successfully!\n";
        $data = json_decode($result->content(), true);
        if (isset($data['data']['id'])) {
            echo "   - Portfolio ID: " . $data['data']['id'] . "\n";
            echo "   - Title: " . $data['data']['title'] . "\n";
            
            // Verify in database
            $portfolio = DB::table('portfolios')
                ->where('id', $data['data']['id'])
                ->first();
                
            if ($portfolio) {
                echo "\n4. Database verification:\n";
                echo "   ✓ Portfolio found in database\n";
                echo "   - main_image URL: " . substr($portfolio->main_image, 0, 80) . "...\n";
                echo "   - Images count: " . DB::table('portfolio_images')
                    ->where('portfolio_id', $portfolio->id)
                    ->count() . "\n";
            }
        }
    } else {
        echo "   ✗ Upload failed with status: " . $result->status() . "\n";
        echo "   Response: " . $result->content() . "\n";
    }
    
    echo "\n✓ Test completed!\n";
    
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    echo "   File: " . $e->getFile() . "\n";
    echo "   Line: " . $e->getLine() . "\n";
    
    // Show last few log entries
    echo "\nRecent logs:\n";
    $logs = DB::table('logs')->latest()->limit(5)->get();
    foreach ($logs as $log) {
        echo "   - " . $log->message . "\n";
    }
}
