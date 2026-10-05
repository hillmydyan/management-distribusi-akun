<?php

namespace App\Livewire\Staff\Account;

use App\Models\Account;
use App\Models\Region;
use App\Models\Device;
use App\Models\AccountHistory;
use App\Models\OperationalProcess;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Imports\AccountsImport;
use Maatwebsite\Excel\Facades\Excel;

class Create extends Component
{
    use WithFileUploads;

    public $upload_mode = 'manual'; // manual or excel

    // Manual Form Fields
    public $tiktok_username = '';
    public $google_email = '';
    public $google_password = '';
    public $phone_number = '';
    public $region_id = '';
    public $account_status = 'ACTIVE';

    // Excel Form Field
    public $excel_file;

    protected $rules = [
        'tiktok_username' => 'nullable|string|max:255',
        'google_email' => 'required|email|max:255',
        'google_password' => 'required|string|max:255',
        'phone_number' => 'nullable|string|max:50',
        'region_id' => 'required|exists:regions,id',
        'account_status' => 'required|in:ACTIVE,LOGOUT,BANNED,INACTIVE',
    ];

    public function setMode($mode)
    {
        $this->upload_mode = $mode;
    }

    public function save()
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
            'created_by' => Auth::id(),
        ]);

        AccountHistory::create([
            'account_id' => $account->id,
            'user_id' => Auth::id(),
            'action' => 'CREATE_ACCOUNT',
            'description' => 'Akun dibuat',
        ]);

        OperationalProcess::create([
            'account_id' => $account->id,
            'status' => 'WAITING'
        ]);

        session()->flash('message', 'Akun berhasil ditambahkan.');
        return redirect()->route('staff.accounts.index');
    }

    public function uploadExcel()
    {
        $this->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        Excel::import(new AccountsImport, $this->excel_file->getRealPath());

        session()->flash('message', 'Semua akun dari Excel berhasil ditambahkan.');
        return redirect()->route('staff.accounts.index');
    }

    public function render()
    {
        return view('livewire.staff.account.create', [
            'regions' => Region::where('status', 'ACTIVE')->get(),
        ])->layout('layouts.app');
    }
}
