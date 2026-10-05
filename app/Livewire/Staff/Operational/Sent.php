<?php

namespace App\Livewire\Staff\Operational;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\User;
use App\Models\Device;
use App\Models\Region;
use App\Models\OperationalProcess;
use App\Models\AccountHistory;
use App\Models\AccountTransferBatch;
use App\Models\AccountTransferBatchItem;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AccountsImport;

class Sent extends Component
{
    use WithFileUploads;

    public $selectedAccounts = [];
    public $category_id;
    public $pic_user_id;
    public $notes;

    public $showManualForm = false;
    public $showExcelForm = false;

    // Manual Form
    public $tiktok_username = '';
    public $google_email = '';
    public $google_password = '';
    public $phone_number = '';
    public $region_id = '';
    public $account_status = 'ACTIVE';

    // Excel Form
    public $excel_file;

    protected function rules()
    {
        if ($this->showManualForm) {
            return [
                'tiktok_username' => 'nullable|string|max:255',
                'google_email' => 'required|email|max:255',
                'google_password' => 'required|string|max:255',
                'phone_number' => 'nullable|string|max:50',
                'region_id' => 'required|exists:regions,id',
                'account_status' => 'required|in:ACTIVE,LOGOUT,BANNED,INACTIVE',
            ];
        }

        if ($this->showExcelForm) {
            return [
                'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            ];
        }

        return [
            'selectedAccounts' => 'required|array|min:1',
            'category_id' => 'required|exists:account_categories,id',
            'pic_user_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ];
    }

    public function toggleManualForm()
    {
        $this->showManualForm = !$this->showManualForm;
        $this->showExcelForm = false;
    }

    public function toggleExcelForm()
    {
        $this->showExcelForm = !$this->showExcelForm;
        $this->showManualForm = false;
    }

    public function saveManual()
    {
        $this->validate();

        $deviceId = null;
        if (!empty($this->phone_number)) {
            $device = Device::firstOrCreate(
                ['phone_number' => $this->phone_number],
                ['device_identifier' => 'HP-' . $this->phone_number, 'status' => 'AVAILABLE']
            );
            $deviceId = $device->id;
        }

        $account_number = 'ACC-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $account = Account::create([
            'account_number' => $account_number,
            'tiktok_username' => $this->tiktok_username,
            'google_email' => $this->google_email,
            'google_password' => encrypt($this->google_password),
            'device_id' => $deviceId,
            'region_id' => $this->region_id,
            'account_status' => $this->account_status,
            'account_source' => 'NEW',
            'created_by' => Auth::id(),
        ]);

        AccountHistory::create([
            'account_id' => $account->id,
            'user_id' => Auth::id(),
            'action' => 'CREATE_ACCOUNT',
            'description' => 'Akun baru dibuat',
        ]);

        OperationalProcess::create([
            'account_id' => $account->id,
            'status' => 'WAITING'
        ]);

        session()->flash('message', 'Akun berhasil dibuat.');
        $this->toggleManualForm();
        $this->reset(['tiktok_username', 'google_email', 'google_password', 'phone_number', 'region_id']);
    }

    public function saveExcel()
    {
        $this->validate();
        Excel::import(new AccountsImport, $this->excel_file->getRealPath());
        session()->flash('message', 'Akun berhasil diimpor dari Excel.');
        $this->toggleExcelForm();
        $this->reset(['excel_file']);
    }

    public function sendToOps()
    {
        $this->validate();

        $batch = AccountTransferBatch::create([
            'batch_number' => 'SEND-' . date('Ymd') . '-' . strtoupper(Str::random(3)),
            'batch_date' => now()->format('Y-m-d'),
            'category_id' => $this->category_id,
            'pic_user_id' => $this->pic_user_id,
            'created_by' => Auth::id(),
            'sent_at' => now(),
            'status' => 'SENT',
        ]);

        foreach ($this->selectedAccounts as $accountId) {
            $process = OperationalProcess::where('account_id', $accountId)->latest()->first();
            if ($process && $process->status === 'WAITING') {
                $process->update([
                    'category_id' => $this->category_id,
                    'pic_user_id' => $this->pic_user_id,
                    'notes' => $this->notes,
                    'sent_at' => now(),
                    'status' => 'SENT',
                ]);

                AccountTransferBatchItem::create([
                    'batch_id' => $batch->id,
                    'account_id' => $accountId,
                    'status' => 'SENT',
                    'notes' => $this->notes,
                ]);

                AccountHistory::create([
                    'account_id' => $accountId,
                    'user_id' => Auth::id(),
                    'action' => 'SEND_TO_OPS',
                    'description' => 'Akun dikirim ke tim Operasional (Batch: ' . $batch->batch_number . ')',
                ]);
            }
        }

        session()->flash('message', count($this->selectedAccounts) . ' akun berhasil dikirim ke Operasional.');
        $this->reset(['selectedAccounts', 'category_id', 'pic_user_id', 'notes']);
    }

    public function render()
    {
        // Hanya akun NEW yang WAITING yang tampil
        $accounts = Account::where('account_source', 'NEW')
            ->whereHas('operationalProcesses', function($q) {
                $q->where('status', 'WAITING');
            })->with(['region', 'device'])->get();

        return view('livewire.staff.operational.sent', [
            'accounts' => $accounts,
            'categories' => AccountCategory::where('status', 'ACTIVE')->get(),
            'pics' => User::role('operasional')->get(),
            'regions' => Region::where('status', 'ACTIVE')->get(),
        ])->layout('layouts.app');
    }
}
