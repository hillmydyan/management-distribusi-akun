<?php

namespace App\Livewire\Staff\YellowCart;

use App\Models\Account;
use App\Models\YellowCartProcess;
use App\Models\YellowCartFailureCategory;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $processesData = [];
    public $failureCategories = [];

    protected $rules = [
        'processesData' => 'array',
        'processesData.*.status' => 'required',
        'processesData.*.failure_category_id' => 'nullable',
        'processesData.*.notes' => 'nullable',
    ];

    public function mount()
    {
        $this->failureCategories = YellowCartFailureCategory::where('status', 'ACTIVE')
            ->whereIn('name', ['Keranjang Kuning Gagal', 'Keranjang Kuning Lepas', 'Keranjang Kuning Ditolak'])
            ->get();
        $this->loadData();
    }

    public function loadData()
    {
        // Accounts that have operational process completed/returned and don't have a successful yellow cart yet
        $accounts = Account::whereHas('operationalProcesses', function($q) {
                $q->where('status', 'RETURNED');
            })
            ->whereDoesntHave('yellowCartProcesses')
            ->with(['region', 'device', 'operationalProcesses'])
            ->get();

        $this->processesData = [];
        foreach ($accounts as $account) {
            $this->processesData[$account->id] = [
                'status' => 'NOT_PROCESSED',
                'failure_category_id' => '',
                'notes' => '',
            ];
        }
    }

    public function simpanSemua()
    {
        $this->validate();

        foreach ($this->processesData as $accountId => $data) {
            if ($data['status'] === 'SUCCESS' || $data['status'] === 'FAILED') {
                if ($data['status'] === 'FAILED' && empty($data['failure_category_id'])) {
                    session()->flash('error', 'Kategori gagal wajib dipilih jika status Tidak Valid.');
                    return;
                }

                YellowCartProcess::create([
                    'account_id' => $accountId,
                    'processed_by' => Auth::id(),
                    'status' => $data['status'],
                    'failure_category_id' => $data['status'] === 'FAILED' ? $data['failure_category_id'] : null,
                    'notes' => $data['notes'],
                    'processed_at' => now(),
                ]);

                // Update account status based on failure category
                if ($data['status'] === 'FAILED' && !empty($data['failure_category_id'])) {
                    $category = YellowCartFailureCategory::find($data['failure_category_id']);
                    if ($category && $category->name === 'Keranjang Kuning Lepas') {
                        Account::where('id', $accountId)->update(['account_status' => 'KERANJANG_LEPAS']);
                    } else {
                        // Mark as inactive if it's another failure
                        Account::where('id', $accountId)->update(['account_status' => 'INACTIVE']);
                    }
                }

                AccountHistory::create([
                    'account_id' => $accountId,
                    'user_id' => Auth::id(),
                    'action' => 'YELLOW_CART_PROCESSED',
                    'description' => 'Proses Keranjang Kuning: ' . $data['status'],
                ]);
            }
        }

        session()->flash('message', 'Hasil Keranjang Kuning berhasil disimpan.');
        $this->loadData();
    }

    public function render()
    {
        $accounts = Account::whereHas('operationalProcesses', function($q) {
                $q->where('status', 'RETURNED');
            })
            ->whereDoesntHave('yellowCartProcesses')
            ->with(['region', 'operationalProcesses'])
            ->latest()
            ->get();

        return view('livewire.staff.yellow-cart.index', [
            'accounts' => $accounts,
        ])->layout('layouts.app');
    }
}
