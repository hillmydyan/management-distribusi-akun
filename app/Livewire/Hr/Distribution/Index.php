<?php

namespace App\Livewire\Hr\Distribution;

use App\Models\Account;
use App\Models\AccountDistribution;
use App\Models\MarketingHolder;
use App\Models\AccountCondition;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $distributionsData = [];
    public $holders = [];
    public $conditions = [];
    public $newHolderName = '';

    protected $rules = [
        'distributionsData' => 'array',
        'distributionsData.*.is_distribute' => 'boolean',
        'distributionsData.*.holder_id' => 'nullable',
        'distributionsData.*.taken_at' => 'nullable',
        'distributionsData.*.username_new' => 'nullable',
        'distributionsData.*.account_condition_id' => 'nullable',
        'distributionsData.*.notes' => 'nullable',
    ];

    public function mount()
    {
        $this->holders = MarketingHolder::where('status', 'ACTIVE')->get();
        $this->conditions = AccountCondition::where('status', 'ACTIVE')
            ->whereNotIn('name', ['Akun Tidak Naik', 'Akun Belum Dipakai', 'Ganti Device', 'Riset Pabrik'])
            ->get();
        $this->loadData();
    }

    public function loadData()
    {
        // Accounts that are VALIDated by HR and not currently DISTRIBUTED
        $accounts = Account::whereHas('verifications', function($q) {
                $q->where('status', 'VALID');
            })
            ->whereDoesntHave('distributions', function($q) {
                $q->where('status', 'DISTRIBUTED');
            })
            ->get();

        $this->distributionsData = [];
        foreach ($accounts as $account) {
            $this->distributionsData[$account->id] = [
                'holder_id' => '',
                'username_new' => '',
                'account_condition_id' => '',
                'notes' => '',
                'taken_at' => now()->format('Y-m-d'),
                'is_distribute' => false,
            ];
        }
    }

    public function tambahHolder()
    {
        $validated = $this->validate([
            'newHolderName' => 'required|string|max:255',
        ]);

        MarketingHolder::create([
            'name' => $this->newHolderName,
            'status' => 'ACTIVE'
        ]);

        $this->newHolderName = '';
        $this->holders = MarketingHolder::where('status', 'ACTIVE')->get();
        session()->flash('message', 'Nama marketing berhasil ditambahkan!');
    }

    public function simpanSemua()
    {
        $this->validate();

        $count = 0;
        foreach ($this->distributionsData as $accountId => $data) {
            if ($data['is_distribute'] && !empty($data['holder_id'])) {
                AccountDistribution::create([
                    'account_id' => $accountId,
                    'holder_id' => $data['holder_id'],
                    'username_new' => $data['username_new'],
                    'distributed_at' => now(),
                    'taken_at' => $data['taken_at'],
                    'status' => 'DISTRIBUTED',
                    'account_condition_id' => $data['account_condition_id'] ?: null,
                    'notes' => $data['notes'],
                ]);

                AccountHistory::create([
                    'account_id' => $accountId,
                    'user_id' => Auth::id(),
                    'action' => 'DISTRIBUTED_TO_MARKETING',
                    'description' => 'Didistribusikan ke Marketing',
                ]);
                
                $count++;
            }
        }

        if ($count > 0) {
            session()->flash('message', $count . ' akun berhasil didistribusikan.');
            $this->loadData();
        } else {
            session()->flash('error', 'Pilih minimal satu akun dengan mencentang checkbox dan mengisi pemegang akun.');
        }
    }

    public function render()
    {
        $accounts = Account::whereHas('verifications', function($q) {
                $q->where('status', 'VALID');
            })
            ->whereDoesntHave('distributions', function($q) {
                $q->where('status', 'DISTRIBUTED');
            })
            ->with(['region', 'verifications' => function($q) {
                $q->where('status', 'VALID')->latest();
            }])
            ->latest()
            ->get();

        return view('livewire.hr.distribution.index', [
            'accounts' => $accounts,
        ])->layout('layouts.app');
    }
}
