<?php

namespace App\Livewire\Hr\Stock;

use App\Models\Account;
use App\Models\StockCheck;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $checksData = [];

    protected $rules = [
        'checksData' => 'array',
        'checksData.*.status' => 'required',
        'checksData.*.notes' => 'nullable',
    ];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        // Accounts that successfully passed Yellow Cart process but haven't been stock-checked
        $accounts = Account::whereHas('yellowCartProcesses', function($q) {
                $q->where('status', 'SUCCESS');
            })
            ->whereDoesntHave('stockChecks')
            ->get();

        $this->checksData = [];
        foreach ($accounts as $account) {
            $this->checksData[$account->id] = [
                'status' => 'PENDING',
                'notes' => '',
            ];
        }
    }

    public function simpanSemua()
    {
        $this->validate();

        $error = false;
        foreach ($this->checksData as $accountId => $data) {
            if ($data['status'] !== 'PENDING') {
                if ($data['status'] !== 'VALID' && empty($data['notes'])) {
                    session()->flash('error', 'Keterangan wajib diisi jika akun bermasalah.');
                    $error = true;
                    continue;
                }

                StockCheck::create([
                    'account_id' => $accountId,
                    'checked_by' => Auth::id(),
                    'status' => $data['status'],
                    'notes' => $data['notes'] ?? null,
                    'checked_at' => now(),
                ]);

                if ($data['status'] === 'GANTI_DEVICE') {
                    $account = Account::find($accountId);
                    if ($account) {
                        $account->update(['account_status' => 'LOGOUT']);
                    }
                }

                AccountHistory::create([
                    'account_id' => $accountId,
                    'user_id' => Auth::id(),
                    'action' => 'HR_STOCK_CHECK',
                    'description' => 'Pengecekan Stok HR: ' . $data['status'],
                ]);
            }
        }

        if (!$error) {
            session()->flash('message', 'Pengecekan stok berhasil disimpan.');
            $this->loadData();
        }
    }

    public function render()
    {
        $accounts = Account::whereHas('yellowCartProcesses', function($q) {
                $q->where('status', 'SUCCESS');
            })
            ->whereDoesntHave('stockChecks')
            ->with(['region', 'device', 'yellowCartProcesses' => function($q) {
                $q->where('status', 'SUCCESS')->latest();
            }])
            ->latest()
            ->get();

        return view('livewire.hr.stock.index', [
            'accounts' => $accounts,
        ])->layout('layouts.app');
    }
}
