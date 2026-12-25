<?php

namespace App\Livewire\Staff\YellowCart;

use App\Models\Account;
use Livewire\Component;

class Rejected extends Component
{
    /**
     * Detail akun dengan kategori Keranjang Kuning Ditolak. Target klik
     * dari card "Akun Ditolak" di dashboard staff_akun — hanya akun yang
     * proses keranjang kuningnya FAILED dengan kategori ini persis, tidak
     * tercampur Gagal Keranjang Kuning / Keranjang Kuning Lepas.
     */
    public function render()
    {
        $accounts = Account::whereHas('yellowCartProcesses', function ($q) {
                $q->where('status', 'FAILED')
                    ->whereHas('failureCategory', function ($fc) {
                        $fc->where('name', 'Keranjang Kuning Ditolak');
                    });
            })
            ->with([
                'region',
                'yellowCartProcesses' => function ($q) {
                    $q->where('status', 'FAILED')
                        ->whereHas('failureCategory', function ($fc) {
                            $fc->where('name', 'Keranjang Kuning Ditolak');
                        })
                        ->latest();
                },
                'yellowCartProcesses.failureCategory',
                'yellowCartProcesses.processor',
            ])
            ->latest()
            ->get();

        return view('livewire.staff.yellow-cart.rejected', [
            'accounts' => $accounts,
        ])->layout('layouts.app');
    }
}

