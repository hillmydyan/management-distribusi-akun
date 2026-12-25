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

class AccountsImportLegacy implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['google_email']) || empty($row['google_password']) || empty($row['region_id'])) {
                continue;
            }

            // Cegah duplikat: kalau email (atau username TikTok, kalau ada) sudah
            // pernah dipakai akun lain di sistem, lewati baris ini alih-alih bikin
            // baris akun baru yang terpisah dari riwayat akun lama.
            $email = trim($row['google_email']);
            $tiktokUsername = isset($row['tiktok_username']) ? trim($row['tiktok_username']) : null;

            $existing = Account::where('google_email', $email)
                ->orWhere(function ($q) use ($tiktokUsername) {
                    if (!empty($tiktokUsername)) {
                        $q->where('tiktok_username', $tiktokUsername);
                    } else {
                        $q->whereRaw('1 = 0');
                    }
                })
                ->first();

            if ($existing) {
                AccountHistory::create([
                    'account_id' => $existing->id,
                    'user_id' => Auth::id(),
                    'action' => 'IMPORT_SKIPPED_DUPLICATE',
                    'description' => 'Baris Excel Legacy dilewati: akun dengan email/username ini sudah ada (account_id ' . $existing->id . '), bukan dibuat baris baru.',
                ]);
                continue;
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

            $isDistributedStr = strtoupper(trim($row['is_distributed'] ?? 'NO'));
            $isAdvertisedStr = strtoupper(trim($row['is_advertised'] ?? 'NO'));
            $marketingName = trim($row['marketing_name'] ?? '');

            $isDistributed = in_array($isDistributedStr, ['YES', 'Y', '1', 'TRUE']);
            $isAdvertised = in_array($isAdvertisedStr, ['YES', 'Y', '1', 'TRUE']);

            $regionVal = trim($row['region_id'] ?? '');
            if (is_numeric($regionVal)) {
                $regionId = $regionVal;
            } else {
                $region = \App\Models\Region::where('name', 'LIKE', '%' . $regionVal . '%')
                    ->orWhere('code', 'LIKE', $regionVal)
                    ->first();
                $regionId = $region ? $region->id : 1; // Default to Indonesia jika tidak ketemu
            }

            $account = Account::create([
                'account_number' => $account_number,
                'tiktok_username' => $row['tiktok_username'] ?? null,
                'google_email' => $row['google_email'],
                'google_password' => encrypt($row['google_password']),
                'device_id' => $deviceId,
                'region_id' => $regionId,
                'account_status' => $row['account_status'] ?? 'ACTIVE',
                'account_source' => 'LEGACY',
                'is_advertised' => $isAdvertised,
                'created_by' => Auth::id(),
            ]);

            AccountHistory::create([
                'account_id' => $account->id,
                'user_id' => Auth::id(),
                'action' => 'CREATE_ACCOUNT',
                'description' => 'Akun lama dibuat (Via Excel)',
            ]);
            
            // Bypass Yellow Cart
            \App\Models\YellowCartProcess::create([
                'account_id' => $account->id,
                'status' => 'SUCCESS',
                'processed_by' => Auth::id(),
                'notes' => 'Auto-pass for legacy account',
                'processed_at' => now(),
            ]);

            // Bypass HR Verification
            \App\Models\AccountVerification::create([
                'account_id' => $account->id,
                'status' => 'VALID',
                'verified_by' => Auth::id(),
                'notes' => 'Auto-pass for legacy account',
                'verified_at' => now(),
            ]);

            if ($isDistributed) {
                $holderId = null;
                if (!empty($marketingName)) {
                    $holder = \App\Models\MarketingHolder::firstOrCreate(
                        ['name' => $marketingName],
                        ['status' => 'ACTIVE']
                    );
                    $holderId = $holder->id;
                }

                \App\Models\AccountDistribution::create([
                    'account_id' => $account->id,
                    'holder_id' => $holderId,
                    'username_new' => $row['username_new'] ?? null,
                    'status' => 'DISTRIBUTED',
                    'distributed_at' => now(),
                    'taken_at' => now(),
                    'notes' => 'Legacy account imported as distributed',
                ]);

                AccountHistory::create([
                    'account_id' => $account->id,
                    'user_id' => Auth::id(),
                    'action' => 'DISTRIBUTED_TO_MARKETING',
                    'description' => 'Didistribusikan ke Marketing (Via Excel)',
                ]);
            }
        }
    }
}

