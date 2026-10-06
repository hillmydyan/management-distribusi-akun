<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

App\Models\Account::query()->delete();
$acc1 = App\Models\Account::create(['account_number' => '111']);
App\Models\StockCheck::create(['account_id' => $acc1->id, 'status' => 'VALID']);

$component = app(Livewire\LivewireManager::class)->test(App\Livewire\Hr\Verification\Index::class);
$component->set('verificationsData.acc_' . $acc1->id . '.status', 'VALID');
print_r($component->get('verificationsData'));
