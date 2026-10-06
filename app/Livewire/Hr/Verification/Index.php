<?php

namespace App\Livewire\Hr\Verification;

use App\Models\Account;
use App\Models\AccountVerification;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $verificationsData = [];

    protected $rules = [
        'verificationsData' => 'array',
        'verificationsData.*.status' => 'required',
        'verificationsData.*.notes' => 'nullable',
    ];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        // Accounts that successfully passed Yellow Cart process but haven't been validated yet
        $accounts = Account::whereHas('stockChecks', function($q) {
                $q->where('status', 'VALID');
            })
            ->whereDoesntHave('verifications', function($q) {
                $q->whereIn('status', ['VALID', 'INVALID']);
            })
            ->get();

        $this->verificationsData = [];
        foreach ($accounts as $account) {
            $this->verificationsData[$account->id] = [
                'status' => 'PENDING',
                'notes' => '',
            ];
        }
    }
    public function updateStatus($accountId, $status)
    {
        $this->verificationsData[$accountId]['status'] = $status;
    }

    public function updateNotes($accountId, $notes)
    {
        $this->verificationsData[$accountId]['notes'] = $notes;
    }

    public function simpanSemua()
    {
        $this->validate();
        \Illuminate\Support\Facades\Log::info('SimpanSemua dipanggil! Data: ' . json_encode($this->verificationsData));

        $error = false;
        $count = 0;
        foreach ($this->verificationsData as $accountId => $data) {
            if ($data['status'] === 'VALID' || $data['status'] === 'INVALID') {
                if ($data['status'] === 'INVALID' && empty($data['notes'])) {
                    session()->flash('error', 'Catatan wajib diisi untuk akun yang INVALID.');
                    $error = true;
                    continue;
                }

                try {
                    AccountVerification::create([
                        'account_id' => $accountId,
                        'verified_by' => Auth::id(),
                        'status' => $data['status'],
                        'notes' => $data['notes'] ?? null,
                        'verified_at' => now(),
                    ]);

                    AccountHistory::create([
                        'account_id' => $accountId,
                        'user_id' => Auth::id(),
                        'action' => 'HR_VERIFICATION',
                        'description' => 'Validasi HR: ' . $data['status'],
                    ]);
                    
                    $count++;
                } catch (\Exception $e) {
                    session()->flash('error', 'Gagal menyimpan ke database: ' . $e->getMessage());
                    $error = true;
                }
            }
        }

        if (!$error) {
            if ($count > 0) {
                session()->flash('message', "Validasi berhasil disimpan ($count akun diproses).");
            } else {
                session()->flash('message', 'Validasi berhasil disimpan (TIDAK ADA DATA VALID/INVALID YANG DITERIMA SERVER).');
            }
            $this->loadData();
        }
    }

    public function render()
    {
        $accounts = Account::whereHas('stockChecks', function($q) {
                $q->where('status', 'VALID');
            })
            ->whereDoesntHave('verifications', function($q) {
                $q->whereIn('status', ['VALID', 'INVALID']);
            })
            ->with(['region'])
            ->latest()
            ->get();

        \Illuminate\Support\Facades\Log::info('HR Verification render called. Accounts count: ' . count($accounts));

        return view('livewire.hr.verification.index', [
            'accounts' => $accounts,
        ])->layout('layouts.app');
    }
}
