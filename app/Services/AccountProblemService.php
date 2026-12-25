<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AccountHistory;
use App\Models\OperationalProcess;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Satu tempat untuk memindahkan akun ke Akun Bermasalah / Email Bermasalah
 * dan mengeluarkannya dari proses Operasional (tahap apa pun) ketika
 * account_status berubah jadi salah satu status bermasalah. Dipakai oleh
 * AccountObserver untuk SEMUA pintu masuk (Operasional, HR Edit, Yellow
 * Cart, dll) secara konsisten - lihat PERUBAHAN 4 & 5.
 */
class AccountProblemService
{
    /**
     * Daftar status "bermasalah" yang sudah ada di kode (dikumpulkan dari
     * validasi account_status di Account/Index.php, Account/Edit.php,
     * Account/Create.php, dan query Hr/Problematic/Index.php yang selama
     * ini menganggap "bukan ACTIVE/LOGOUT" = bermasalah). Dipakai di semua
     * tempat yang perlu cek "apakah status ini bermasalah".
     */
    public const PROBLEMATIC_STATUSES = [
        'BANNED',
        'INACTIVE',
        'KERANJANG_LEPAS',
        'EMAIL_BERMASALAH',
    ];

    public static function isProblematic(?string $status): bool
    {
        return $status !== null && in_array($status, self::PROBLEMATIC_STATUSES, true);
    }

    /**
     * Dipanggil oleh AccountObserver setiap kali account_status sebuah akun
     * berubah MENJADI status bermasalah. Mengeluarkan akun dari proses
     * Operasional di tahap apa pun (On Progress ATAU tinggal dikembalikan/
     * COMPLETED) dengan menutup OperationalProcess ke status FAILED, dan
     * mencatat satu riwayat akun (siapa/role, kapan, status akun
     * sebelum-sesudah, tahap proses Operasional saat itu).
     *
     * Aman dipanggil berulang: kalau proses sudah di status terminal
     * (FAILED/RETURNED/RETURNED_REVISION), tidak ada proses yang
     * ditemukan/diubah lagi -> tidak ada riwayat/efek dobel.
     * Akun yang sedang tidak ada di proses Operasional sama sekali juga
     * aman dipanggil (tidak error, cuma tidak ada proses yang dikeluarkan).
     */
    public static function handleAccountBecameProblematic(
        Account $account,
        string $oldStatus,
        string $newStatus
    ): void {
        DB::transaction(function () use ($account, $oldStatus, $newStatus) {
            $actor = Auth::user();

            // Cari proses Operasional akun ini yang masih "aktif" di antrean
            // mana pun: masih berjalan (WAITING/SENT/RECEIVED/ON_PROGRESS)
            // atau sudah selesai dan tinggal dikembalikan (COMPLETED).
            // Status terminal (FAILED/RETURNED/RETURNED_REVISION) berarti
            // akun ini sudah tidak ada di antrean mana pun -> tidak disentuh.
            $process = OperationalProcess::where('account_id', $account->id)
                ->whereIn('status', ['WAITING', 'SENT', 'RECEIVED', 'ON_PROGRESS', 'COMPLETED'])
                ->latest()
                ->first();

            $processStageAtThatTime = $process?->status ?? 'TIDAK_ADA_PROSES_AKTIF';

            if ($process) {
                $process->update([
                    'status' => 'FAILED',
                    'completed_at' => now(),
                ]);
            }

            $actorLabel = $actor
                ? ($actor->name . ' (' . ($actor->getRoleNames()->first() ?? 'role tidak diketahui') . ')')
                : 'Sistem';

            AccountHistory::create([
                'account_id' => $account->id,
                'user_id' => $actor?->id,
                'action' => 'MARKED_PROBLEMATIC',
                'old_value' => $oldStatus,
                'new_value' => $newStatus,
                'description' => sprintf(
                    'Akun ditandai %s oleh %s. Tahap proses Operasional saat itu: %s. %s',
                    $newStatus,
                    $actorLabel,
                    $processStageAtThatTime,
                    $process
                        ? 'Akun langsung dikeluarkan dari antrean proses (tanpa alur pengembalian) dan masuk Akun/Email Bermasalah.'
                        : 'Akun tidak sedang ada di proses Operasional manapun; langsung masuk Akun/Email Bermasalah.'
                ),
            ]);
        });
    }
}

