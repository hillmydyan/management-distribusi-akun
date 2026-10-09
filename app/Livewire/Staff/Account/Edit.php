<?php

namespace App\Livewire\Staff\Account;

use App\Models\Account;
use App\Models\Region;
use App\Models\Device;
use App\Models\AccountHistory;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{
    public $accountId;
    public $account_number;
    
    public $tiktok_username = '';
    public $google_email = '';
    public $google_password = '';
    public $phone_number = '';
    public $region_id = '';
    public $account_status = '';
    public $username_new = '';

    protected $rules = [
        'tiktok_username' => 'nullable|string|max:255',
        'google_email' => 'required|email|max:255',
        'google_password' => 'nullable|string|max:255',
        'phone_number' => 'nullable|string|max:50',
        'region_id' => 'required|exists:regions,id',
        'account_status' => 'required|in:ACTIVE,LOGOUT,BANNED,INACTIVE,KERANJANG_LEPAS,EMAIL_BERMASALAH',
        'username_new' => 'nullable|string|max:255',
    ];

    public function mount($id)
    {
        $this->accountId = $id;
        $account = Account::with('device')->findOrFail($id);

        $this->account_number = $account->account_number;
        $this->tiktok_username = $account->tiktok_username;
        $this->google_email = $account->google_email;
        $this->google_password = ''; // Dikosongkan, jika diisi baru akan diubah
        $this->phone_number = $account->device ? $account->device->phone_number : '';
        $this->region_id = $account->region_id;
        $this->account_status = $account->account_status;

        $latestDist = $account->distributions()->latest()->first();
        if ($latestDist) {
            $this->username_new = $latestDist->username_new;
        }
    }

    public function save()
    {
        $this->validate();

        $account = Account::findOrFail($this->accountId);

        $deviceId = $account->device_id;
        if (!empty($this->phone_number)) {
            $device = Device::firstOrCreate(
                ['phone_number' => $this->phone_number],
                ['device_identifier' => 'HP-' . $this->phone_number, 'status' => 'AVAILABLE']
            );
            $deviceId = $device->id;
        } else {
            $deviceId = null;
        }

        $data = [
            'tiktok_username' => $this->tiktok_username,
            'google_email' => $this->google_email,
            'device_id' => $deviceId,
            'region_id' => $this->region_id,
            'account_status' => $this->account_status,
        ];

        if (!empty($this->google_password)) {
            $data['google_password'] = encrypt($this->google_password);
        }

        $account->update($data);

        $latestDist = $account->distributions()->latest()->first();
        if ($latestDist && $this->username_new !== $latestDist->username_new) {
            $latestDist->update(['username_new' => $this->username_new]);
        }

        AccountHistory::create([
            'account_id' => $account->id,
            'user_id' => Auth::id(),
            'action' => 'EDIT_ACCOUNT',
            'description' => 'Profil akun diperbarui oleh Staff',
        ]);

        session()->flash('message', 'Perubahan pada akun ' . $this->account_number . ' berhasil disimpan.');
        return redirect()->route('staff.accounts.index');
    }

    public function render()
    {
        return view('livewire.staff.account.edit', [
            'regions' => Region::where('status', 'ACTIVE')->get(),
        ])->layout('layouts.app');
    }
}
