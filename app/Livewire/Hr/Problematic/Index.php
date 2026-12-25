<?php

namespace App\Livewire\Hr\Problematic;

use App\Models\Account;
use Livewire\Component;

class Index extends Component
{
    /**
     * Filter alasan ("Email Bermasalah"): kosong = semua, atau salah satu
     * dari INACTIVE / BANNED / OTHER (sumber lain seperti Validasi HR,
     * Cek Stok HR, Keranjang Kuning Staff).
     */
    public $reasonFilter = '';

    protected $queryString = [
        'reasonFilter' => ['except' => ''],
    ];

    public function render()
    {
        // Accounts that failed in any of the stages
        $query = Account::where(function($query) {
                // Failed at Keranjang Kuning (Staff)
                $query->whereHas('yellowCartProcesses', function($q) {
                    $q->where('status', 'FAILED');
                })
                // Failed at HR Stock Check
                ->orWhereHas('stockChecks', function($q) {
                    $q->whereIn('status', ['KERANJANG_LEPAS', 'BANNED']);
                })
                // Failed at HR Verification
                ->orWhereHas('verifications', function($q) {
                    $q->where('status', 'INVALID');
                })
                // Manually edited status by HR, atau ditandai Banned/Inactive
                // (termasuk dari Operasional saat On Progress - lihat
                // AccountProblemService).
                ->orWhereNotIn('account_status', ['ACTIVE', 'LOGOUT']);
            });

        if ($this->reasonFilter === 'INACTIVE') {
            $query->where('account_status', 'INACTIVE');
        } elseif ($this->reasonFilter === 'BANNED') {
            $query->where('account_status', 'BANNED');
        } elseif ($this->reasonFilter === 'OTHER') {
            $query->whereNotIn('account_status', ['INACTIVE', 'BANNED']);
        }

        $accounts = $query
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

