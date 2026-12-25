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
    public $search = '';

    // Select All checkbox state. Always re-derived from the real per-row
    // data (see syncSelectAllState) instead of being trusted standalone,
    // so it can never drift out of sync with actual selections.
    public $selectAll = false;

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
            ->whereNotIn('name', ['Akun Belum Dipakai', 'Ganti Device', 'Riset Pabrik'])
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

        // Preserve in-progress selections/edits for accounts still present
        // in the refreshed dataset, keyed by the account's unique id (never
        // by array position) so rows can't silently swap selection state.
        $previousData = $this->distributionsData;

        $this->distributionsData = [];
        foreach ($accounts as $account) {
            $this->distributionsData[$account->id] = $previousData[$account->id] ?? [
                'holder_id' => '',
                'username_new' => '',
                'account_condition_id' => '',
                'notes' => '',
                'taken_at' => now()->format('Y-m-d'),
                'is_distribute' => false,
            ];
        }

        $this->syncSelectAllState();
    }

    /**
     * Fires when the header checkbox is toggled by the user. Applies the
     * new value to every currently-rendered row, keyed by account id.
     */
    public function updatedSelectAll($value)
    {
        foreach ($this->distributionsData as $accountId => $data) {
            $this->distributionsData[$accountId]['is_distribute'] = (bool) $value;
        }
    }

    /**
     * Generic Livewire property-updated hook. Used to detect any individual
     * row checkbox change (distributionsData.{id}.is_distribute) and
     * re-derive the Select All checkbox from the real data, so toggling one
     * row can never leave Select All showing a stale/wrong state.
     */
    public function updated($name, $value)
    {
        if (str_starts_with($name, 'distributionsData.') && str_ends_with($name, '.is_distribute')) {
            $this->syncSelectAllState();
        }
    }

    private function syncSelectAllState(): void
    {
        $total = count($this->distributionsData);

        if ($total === 0) {
            $this->selectAll = false;
            return;
        }

        $selectedCount = 0;
        foreach ($this->distributionsData as $data) {
            if (!empty($data['is_distribute'])) {
                $selectedCount++;
            }
        }

        // Fully selected => checked; none or partial => unchecked (partial
        // is exposed separately via isIndeterminate for the UI to render
        // the native indeterminate visual honestly).
        $this->selectAll = $selectedCount === $total;
    }

    public function getSelectedCountProperty()
    {
        return count(array_filter($this->distributionsData, fn($data) => !empty($data['is_distribute'])));
    }

    public function getIsIndeterminateProperty()
    {
        $count = $this->selectedCount;
        return $count > 0 && $count < count($this->distributionsData);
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

        // Re-fetch which account ids are currently valid for distribution.
        // Guards against acting on stale/removed rows and prevents a
        // double-submit replaying already-distributed accounts.
        $validAccountIds = Account::whereHas('verifications', function($q) {
                $q->where('status', 'VALID');
            })
            ->whereDoesntHave('distributions', function($q) {
                $q->where('status', 'DISTRIBUTED');
            })
            ->pluck('id')
            ->flip();

        $count = 0;
        foreach ($this->distributionsData as $accountId => $data) {
            if (!isset($validAccountIds[$accountId])) {
                continue;
            }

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
            // Distributed accounts drop out of the base query, so reloading
            // also clears their now-invalid selection state automatically.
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

        $term = trim($this->search);
        if ($term !== '') {
            // Filter in PHP, not DB: "pemegang" here is still an
            // in-progress dropdown selection (distributionsData.holder_id),
            // not a saved relation, so it can't be queried via whereHas.
            $accounts = $accounts->filter(function ($account) use ($term) {
                if (stripos($account->tiktok_username ?? '', $term) !== false) {
                    return true;
                }

                $holderId = $this->distributionsData[$account->id]['holder_id'] ?? null;
                $holderName = $holderId ? optional($this->holders->firstWhere('id', $holderId))->name : null;

                return $holderName && stripos($holderName, $term) !== false;
            });
        }

        return view('livewire.hr.distribution.index', [
            'accounts' => $accounts,
        ])->layout('layouts.app');
    }
}

