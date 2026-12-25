<?php

namespace App\Observers;

use App\Models\Account;
use App\Services\AccountProblemService;

/**
 * Observer tunggal untuk semua perubahan account_status, dari pintu masuk
 * mana pun (Operasional/Processing, HR/Edit, Yellow Cart, Create, Import,
 * dll). Ini implementasi PERUBAHAN 4 & 5: satu logic yang sama dipakai di
 * semua tempat, ditaruh di observer (bukan di masing-masing controller).
 */
class AccountObserver
{
    /**
     * Dipanggil otomatis oleh Eloquent setelah sebuah Account disimpan.
     * Kalau account_status berubah MENJADI salah satu status bermasalah
     * (lihat AccountProblemService::PROBLEMATIC_STATUSES), akun langsung
     * dikeluarkan dari proses Operasional (tahap apa pun) dan dicatat di
     * riwayat akun lewat AccountProblemService.
     */
    public function updated(Account $account): void
    {
        if (!$account->wasChanged('account_status')) {
            return;
        }

        $newStatus = $account->account_status;
        if (!AccountProblemService::isProblematic($newStatus)) {
            return;
        }

        $oldStatus = $account->getOriginal('account_status');

        AccountProblemService::handleAccountBecameProblematic($account, $oldStatus, $newStatus);
    }
}

