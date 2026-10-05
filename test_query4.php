<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$accounts = Account::whereHas('verifications', function($q) {
    $q->where('status', 'VALID');
})->whereDoesntHave('distributions', function($q) {
    $q->where('status', 'DISTRIBUTED');
})->get();

echo "Distribusi HR counts: " . count($accounts) . "\n";
