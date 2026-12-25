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

    // Select All checkbox state, always re-derived from $selectedAccounts
    // vs the currently rendered account id list (see syncSelectAllState).
    public $selectAll = false;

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

    // Edit Modal
    public $editingAccountId = null;
    public $edit_tiktok_username = '';
    public $edit_google_email = '';
    public $edit_phone_number = '';
    public $edit_region_id = '';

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

        if ($this->editingAccountId !== null) {
            return [
                'edit_tiktok_username' => 'nullable|string|max:255',
                'edit_google_email' => 'required|email|max:255',
                'edit_phone_number' => 'nullable|string|max:50',
                'edit_region_id' => 'required|exists:regions,id',
            ];
        }

        return [
            'selectedAccounts' => 'required|array|min:1',
            'category_id' => 'required|exists:account_categories,id',
            'pic_user_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ];
    }

    private function currentAccountIds(): array
    {
        return Account::where('account_source', 'NEW')
            ->whereHas('operationalProcesses', function ($q) {
                $q->where('status', 'WAITING');
            })
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->all();
    }

    /**
     * Fires when the Select All header checkbox is toggled. Sets
     * $selectedAccounts to either every currently-rendered account id, or
     * empty, based on the real account list (never a cached/stale list).
     */
    public function updatedSelectAll($value)
    {
        $this->selectedAccounts = $value ? $this->currentAccountIds() : [];
    }

    /**
     * Generic Livewire property-updated hook. Detects manual checkbox
     * changes on $selectedAccounts and re-derives selectAll from the real
     * comparison against the current account list, so the header checkbox
     * can never show a state that doesn't match actual selections.
     */
    public function updated($name, $value)
    {
        if ($name === 'selectedAccounts' || str_starts_with($name, 'selectedAccounts.')) {
            $this->syncSelectAllState();
        }
    }

    private function syncSelectAllState(): void
    {
        $currentIds = $this->currentAccountIds();
        $total = count($currentIds);

        if ($total === 0) {
            $this->selectAll = false;
            return;
        }

        $selected = array_map('strval', $this->selectedAccounts);
        $selectedValidCount = count(array_intersect($currentIds, $selected));

        $this->selectAll = $selectedValidCount === $total;
    }

    public function getIsIndeterminateProperty()
    {
        $currentIds = $this->currentAccountIds();
        $total = count($currentIds);
        if ($total === 0) {
            return false;
        }
        $selected = array_map('strval', $this->selectedAccounts);
        $selectedValidCount = count(array_intersect($currentIds, $selected));
        return $selectedValidCount > 0 && $selectedValidCount < $total;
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
        $this->syncSelectAllState();
    }

    /**
     * Open the edit modal for a single account row. Only accounts that are
     * still in the current "Akun Tersedia" list (NEW + WAITING) may be
     * edited here; the query guard in editAccount/updateAccount keeps this
     * consistent with what render() actually displays.
     */
    public function editAccount($accountId)
    {
        $account = Account::where('account_source', 'NEW')
            ->whereHas('operationalProcesses', function ($q) {
                $q->where('status', 'WAITING');
            })
            ->with('device')
            ->find($accountId);

        if (!$account) {
            session()->flash('error', 'Akun tidak ditemukan atau sudah tidak tersedia untuk diedit.');
            return;
        }

        $this->editingAccountId = $account->id;
        $this->edit_tiktok_username = $account->tiktok_username ?? '';
        $this->edit_google_email = $account->google_email;
        $this->edit_phone_number = optional($account->device)->phone_number ?? '';
        $this->edit_region_id = $account->region_id ?? '';
        $this->resetErrorBag();
    }

    public function cancelEdit()
    {
        $this->editingAccountId = null;
        $this->reset(['edit_tiktok_username', 'edit_google_email', 'edit_phone_number', 'edit_region_id']);
        $this->resetErrorBag();
    }

    public function updateAccount()
    {
        if ($this->editingAccountId === null) {
            return;
        }

        $this->validate();

        $account = Account::where('account_source', 'NEW')
            ->whereHas('operationalProcesses', function ($q) {
                $q->where('status', 'WAITING');
            })
            ->find($this->editingAccountId);

        if (!$account) {
            session()->flash('error', 'Akun tidak ditemukan atau sudah tidak tersedia untuk diedit.');
            $this->cancelEdit();
            return;
        }

        $deviceId = null;
        if (!empty($this->edit_phone_number)) {
            $device = Device::firstOrCreate(
                ['phone_number' => $this->edit_phone_number],
                ['device_identifier' => 'HP-' . $this->edit_phone_number, 'status' => 'AVAILABLE']
            );
            $deviceId = $device->id;
        }

        $account->update([
            'tiktok_username' => $this->edit_tiktok_username,
            'google_email' => $this->edit_google_email,
            'device_id' => $deviceId,
            'region_id' => $this->edit_region_id,
        ]);

        AccountHistory::create([
            'account_id' => $account->id,
            'user_id' => Auth::id(),
            'action' => 'UPDATE_ACCOUNT',
            'description' => 'Data akun diperbarui sebelum dikirim ke Operasional',
        ]);

        session()->flash('message', 'Data akun berhasil diperbarui.');
        $this->cancelEdit();
    }

    public function sendToOps()
    {
        $this->validate();

        // Only act on ids still valid (defends against stale selection if
        // an account was removed/edited out of eligibility concurrently).
        $validIds = $this->currentAccountIds();
        $toSend = array_values(array_intersect(array_map('strval', $this->selectedAccounts), $validIds));

        $batch = AccountTransferBatch::create([
            'batch_number' => 'SEND-' . date('Ymd') . '-' . strtoupper(Str::random(3)),
            'batch_date' => now()->format('Y-m-d'),
            'category_id' => $this->category_id,
            'pic_user_id' => $this->pic_user_id,
            'created_by' => Auth::id(),
            'sent_at' => now(),
            'status' => 'SENT',
        ]);

        $count = 0;
        foreach ($toSend as $accountId) {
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

                $count++;
            }
        }

        session()->flash('message', $count . ' akun berhasil dikirim ke Operasional.');
        $this->reset(['selectedAccounts', 'category_id', 'pic_user_id', 'notes', 'selectAll']);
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

