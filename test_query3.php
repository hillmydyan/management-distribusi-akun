<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$accounts = App\Models\Account::whereHas('yellowCartProcesses', function($q) {
    $q->where('status', 'SUCCESS');
})->whereDoesntHave('stockChecks')->get();

echo "Stok Akun counts: " . count($accounts) . "\n";
foreach($accounts as $acc) echo "- " . $acc->id . "\n";
