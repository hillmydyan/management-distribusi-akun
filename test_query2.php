<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$accounts = App\Models\Account::whereHas('stockChecks', function($q) {
    $q->where('status', 'VALID');
})
->whereDoesntHave('verifications', function($q) {
    $q->whereIn('status', ['VALID', 'INVALID']);
})
->get();

foreach ($accounts as $account) {
    echo "ID: " . $account->id . "\n";
}
