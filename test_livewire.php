<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Create 2 fake accounts
App\Models\Account::query()->delete();
$acc1 = App\Models\Account::factory()->create(['account_number' => '111']);
$acc2 = App\Models\Account::factory()->create(['account_number' => '222']);
App\Models\StockCheck::factory()->create(['account_id' => $acc1->id, 'status' => 'VALID']);
App\Models\StockCheck::factory()->create(['account_id' => $acc2->id, 'status' => 'VALID']);

$component = app(Livewire\LivewireManager::class)->test(App\Livewire\Hr\Verification\Index::class);
$component->call('updateStatus', $acc1->id, 'VALID');
echo json_encode($component->get('verificationsData'));
