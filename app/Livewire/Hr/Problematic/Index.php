<?php

namespace App\Livewire\Hr\Problematic;

use App\Models\Account;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        // Accounts that failed in any of the stages
        $accounts = Account::where(function($query) {
                // Failed at Keranjang Kuning (Staff)
                $query->whereHas('yellowCartProcesses', function($q) {
                    $q->where('status', 'FAILED');
                })
                // Failed at HR Stock Check
                ->orWhereHas('stockChecks', function($q) {
                    $q->whereIn('status', ['KERANJANG_LEPAS', 'BANNED', 'GANTI_DEVICE']);
                })
                // Failed at HR Verification
                ->orWhereHas('verifications', function($q) {
                    $q->where('status', 'INVALID');
                })
                // Manually edited status by HR
                ->orWhereNotIn('account_status', ['ACTIVE', 'LOGOUT']);
            })
            ->with([
                'region', 
                'yellowCartProcesses' => function($q) { $q->latest(); },
                'yellowCartProcesses.failureCategory',
                'stockChecks' => function($q) { $q->latest(); },
                'verifications' => function($q) { $q->latest(); }
            ])
            ->latest()
            ->get();

        return view('livewire.hr.problematic.index', [
            'accounts' => $accounts,
        ])->layout('layouts.app');
    }
}
