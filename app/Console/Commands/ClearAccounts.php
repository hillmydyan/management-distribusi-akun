<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearAccounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accounts:clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menghapus seluruh data akun beserta riwayat dan prosesnya (tanpa menghapus user/pengguna).';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->confirm('PERINGATAN: Anda akan menghapus SELURUH data akun beserta riwayatnya. Lanjutkan?')) {
            $this->info('Dibatalkan.');
            return;
        }

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        \App\Models\AccountHistory::truncate();
        \App\Models\AccountVerification::truncate();
        \App\Models\AccountDistribution::truncate();
        \App\Models\OperationalProcess::truncate();
        \App\Models\YellowCartProcess::truncate();
        \App\Models\StockCheck::truncate();
        \App\Models\Account::truncate();
        
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->info('Seluruh data akun berhasil dibersihkan!');
    }
}
