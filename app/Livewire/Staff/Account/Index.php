<?php

namespace App\Livewire\Staff\Account;

use App\Models\Account;
use App\Models\Region;
use App\Models\Device;
use App\Models\AccountHistory;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AccountsImportLegacy;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $search = '';
    public $region_id = '';
    public $status = '';
    public $date_from = '';
    public $date_to = '';

    public $showManualForm = false;
    public $showExcelForm = false;

    // Manual Form
    public $tiktok_username = '';
    public $google_email = '';
    public $google_password = '';
    public $phone_number = '';
    public $account_region_id = '';
    public $account_status = 'ACTIVE';

    // Excel Form
    public $excel_file;

    protected $queryString = ['search', 'region_id', 'status', 'date_from', 'date_to'];

    public function updatingSearch()
    {
        $this->resetPage();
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
        $this->validate([
            'tiktok_username' => 'nullable|string|max:255',
            'google_email' => 'required|email|max:255',
            'google_password' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'account_region_id' => 'required|exists:regions,id',
            'account_status' => 'required|in:ACTIVE,LOGOUT,BANNED,INACTIVE,KERANJANG_LEPAS',
        ]);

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
            'region_id' => $this->account_region_id,
            'account_status' => $this->account_status,
            'account_source' => 'LEGACY',
            'created_by' => Auth::id(),
        ]);

        AccountHistory::create([
            'account_id' => $account->id,
            'user_id' => Auth::id(),
            'action' => 'CREATE_ACCOUNT',
            'description' => 'Akun lama dibuat (LEGACY)',
        ]);

        session()->flash('message', 'Akun lama berhasil ditambahkan ke Daftar Akun.');
        $this->toggleManualForm();
        $this->reset(['tiktok_username', 'google_email', 'google_password', 'phone_number', 'account_region_id']);
    }

    public function saveExcel()
    {
        $this->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240',
        ]);
        
        Excel::import(new AccountsImportLegacy, $this->excel_file->getRealPath());
        
        session()->flash('message', 'Akun lama berhasil diimpor dari Excel.');
        $this->toggleExcelForm();
        $this->reset(['excel_file']);
    }

    public function downloadTemplate()
    {
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=template_akun_lama.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'tiktok_username', 'google_email', 'google_password', 'region_id', 'phone_number', 
            'account_status', 'is_distributed', 'marketing_name', 'is_advertised'
        ];

        $callback = function() use($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fputcsv($file, ['@contoh_akun1', 'email1@gmail.com', 'pass123', '1', '1', 'ACTIVE', 'YES', 'Andi', 'YES']);
            fputcsv($file, ['@contoh_akun2', 'email2@gmail.com', 'pass123', '2', '2', 'ACTIVE', 'NO', '', 'NO']);
            fclose($file);
        };

        return response()->streamDownload($callback, 'template_akun_lama.csv', $headers);
    }

    public function toggleReRaised($accountId)
    {
        // Only HR should be able to toggle this ideally, but we can do a role check
        if (Auth::user()->hasRole('hr')) {
            $account = Account::find($accountId);
            if ($account) {
                $account->is_re_raised = !$account->is_re_raised;
                $account->save();
                
                $statusMsg = $account->is_re_raised ? 'ditandai Dinaikan Ulang' : 'dilepas dari tanda Dinaikan Ulang';
                session()->flash('message', "Akun {$account->tiktok_username} berhasil {$statusMsg}.");
            }
        } else {
            session()->flash('error', 'Hanya HR yang dapat menggunakan fitur ini.');
        }
    }

    public function render()
    {
        $query = Account::with(['region', 'device', 'creator']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('tiktok_username', 'like', '%' . $this->search . '%')
                  ->orWhere('google_email', 'like', '%' . $this->search . '%')
                  ->orWhere('account_number', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->region_id) {
            $query->where('region_id', $this->region_id);
        }

        if ($this->status) {
            $query->where('account_status', $this->status);
        }

        if ($this->date_from) {
            $query->whereDate('created_at', '>=', $this->date_from);
        }

        if ($this->date_to) {
            $query->whereDate('created_at', '<=', $this->date_to);
        }

        $accounts = $query->with([
            'operationalProcesses', 
            'yellowCartProcesses', 
            'verifications', 
            'distributions.holder'
        ])->latest()->paginate(10);
        $regions = Region::where('status', 'ACTIVE')->get();

        return view('livewire.staff.account.index', [
            'accounts' => $accounts,
            'regions' => $regions,
        ])->layout('layouts.app');
    }
}
