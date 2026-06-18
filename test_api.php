<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

$routesToTest = [
    '/api/categories' => 'GET', // Require Role
    '/api/posts' => 'GET',
    '/api/auth/me' => 'GET'
];

echo "=== TESTING ROUTES ===" . PHP_EOL;

// Mock user login for Sanctum (bypass sanctum token for test)
// Create a fake user directly
$user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

foreach ($routesToTest as $uri => $method) {
    $request = \Illuminate\Http\Request::create($uri, $method);
    $request->headers->set('Accept', 'application/json');
    
    // Authenticate as user for routes that need it
    $app['auth']->guard('sanctum')->setUser($user);
    $request->setUserResolver(function() use ($user) { return $user; });

    $response = $kernel->handle($request);
    
    echo str_pad("[$method] $uri ", 35, ".") . " HTTP " . $response->getStatusCode() . PHP_EOL;
    
    if ($response->getStatusCode() >= 400) {
        $content = json_decode($response->getContent(), true);
        if ($content && isset($content['message'])) {
             echo "   -> Error: " . $content['message'] . PHP_EOL;
        } else {
             $errMsg = substr(strip_tags($response->getContent()), 0, 150);
             echo "   -> Output: " . str_replace("\n", " ", $errMsg) . "..." . PHP_EOL;
        }
    }
    
    $kernel->terminate($request, $response);
}

echo "======================" . PHP_EOL;
