<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Region;
use App\Models\AccountCondition;
use App\Models\YellowCartFailureCategory;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles
        $roleStaffAkun = Role::create(['name' => 'staff_akun']);
        $roleOperasional = Role::create(['name' => 'operasional']);
        $roleHr = Role::create(['name' => 'hr']);

        // 2. Users
        $staff = User::create([
            'name' => 'Staff Akun 1',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
        ]);
        $staff->assignRole($roleStaffAkun);

        $op = User::create([
            'name' => 'Operasional 1',
            'email' => 'operasional@example.com',
            'password' => Hash::make('password'),
        ]);
        $op->assignRole($roleOperasional);

        $hr = User::create([
            'name' => 'HR 1',
            'email' => 'hr@example.com',
            'password' => Hash::make('password'),
        ]);
        $hr->assignRole($roleHr);

        $roleSuperAdmin = Role::create(['name' => 'super_admin']);
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'),
        ]);
        $superAdmin->assignRole($roleSuperAdmin);

        // 3. Regions & Categories
        $regions = [
            ['name' => 'Indonesia', 'code' => 'ID'],
            ['name' => 'Malaysia', 'code' => 'MY'],
            ['name' => 'Philippines', 'code' => 'PH'],
            ['name' => 'Mexico', 'code' => 'MX'],
        ];
        foreach ($regions as $region) {
            Region::firstOrCreate(['name' => $region['name']], $region);
        }

        \App\Models\AccountCategory::create(['name' => 'Akun Baru']);
        \App\Models\AccountCategory::create(['name' => 'Akun Lama']);

        // 4. Yellow Cart Failure Categories
        $failures = [
            'Keranjang Kuning Gagal',
            'Email Bermasalah',
            'Keranjang Kuning Lepas',
            'Keranjang Kuning Ditolak',
            'Ganti Device',
            'Riset Pabrik',
        ];
        foreach ($failures as $f) {
            YellowCartFailureCategory::create(['name' => $f]);
        }

        // 5. Account Conditions
        $conditions = [
            'Aktif',
            'Banned',
            'Akun Tidak Naik',
            'Bermasalah Verifikasi',
            'Akun Belum Dipakai',
            'Keranjang Kuning Lepas',
            'Email Bermasalah',
            'Keranjang Kuning Gagal',
            'Ganti Device',
            'Riset Pabrik',
            'Logout',
        ];
        foreach ($conditions as $c) {
            AccountCondition::create(['name' => $c]);
        }
    }
}
