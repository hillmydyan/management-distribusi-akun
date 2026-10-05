<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$component = app(Livewire\LivewireManager::class)->test(\App\Livewire\Hr\Verification\Index::class);
echo "Component tested successfully!";
