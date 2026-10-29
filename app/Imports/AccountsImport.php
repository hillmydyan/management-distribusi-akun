<?php

namespace App\Imports;

use App\Models\Account;
use App\Models\AccountHistory;
use App\Models\OperationalProcess;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AccountsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Essential fields: google_email, google_password, region_id
            if (empty($row['google_email']) || empty($row['google_password']) || empty($row['region_id'])) {
                continue; // skip incomplete rows
            }

            $deviceId = null;
            $phoneNumber = $row['phone_number'] ?? $row['no_hp'] ?? null;
            if (!empty($phoneNumber)) {
                $device = \App\Models\Device::firstOrCreate(
                    ['phone_number' => $phoneNumber],
                    ['device_identifier' => 'HP-' . $phoneNumber, 'status' => 'AVAILABLE']
                );
                $deviceId = $device->id;
            }

            $account_number = 'ACC-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            $regionVal = trim($row['region_id'] ?? '');
            if (is_numeric($regionVal)) {
                $regionId = $regionVal;
            } else {
                $region = \App\Models\Region::where('name', 'LIKE', '%' . $regionVal . '%')
                    ->orWhere('code', 'LIKE', $regionVal)
                    ->first();
                $regionId = $region ? $region->id : 1;
            }

            $account = Account::create([
                'account_number' => $account_number,
                'tiktok_username' => $row['tiktok_username'] ?? null,
                'google_email' => $row['google_email'],
                'google_password' => encrypt($row['google_password']),
                'device_id' => $deviceId,
                'region_id' => $regionId,
                'account_status' => $row['account_status'] ?? 'ACTIVE',
                'account_source' => 'NEW',
                'created_by' => Auth::id(),
            ]);

            AccountHistory::create([
                'account_id' => $account->id,
                'user_id' => Auth::id(),
                'action' => 'CREATE_ACCOUNT',
                'description' => 'Akun dibuat (Via Excel)',
            ]);

            OperationalProcess::create([
                'account_id' => $account->id,
                'status' => 'WAITING'
            ]);
        }
    }
}
