<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
try {
    $kernel->call('migrate:fresh', ['--force' => true, '--seed' => true]);
} catch (\Exception $e) {
    file_put_contents('error.log', $e->getMessage());
}
