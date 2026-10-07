<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->hasRole('staff_akun')) {
            $regions = \App\Models\Region::withCount('accounts')->get();
            $totalAkun = \App\Models\Account::count();
            
            // "Akun Aktif" -> Status ACTIVE, TAPI bukan akun bermasalah (tidak failed kerkun, tidak invalid)
            $totalAkunAktif = \App\Models\Account::where('account_status', 'ACTIVE')
                ->whereDoesntHave('yellowCartProcesses', function($q) {
                    $q->where('status', 'FAILED');
                })
                ->whereDoesntHave('verifications', function($q) {
                    $q->where('status', 'NOT_VALID');
                })
                ->count();
            
            // "akun di proses" (dalam tahap Operasional: SENT, RECEIVED, ON_PROGRESS)
            $akunDiproses = \App\Models\OperationalProcess::whereIn('status', ['SENT', 'RECEIVED', 'ON_PROGRESS'])->count();
            
            // "akun gagal kerkun" (Hanya yang kategorinya "Gagal Keranjang Kuning")
            $akunGagalKerkun = \App\Models\YellowCartProcess::where('status', 'FAILED')
                ->whereHas('failureCategory', function($q) {
                    $q->where('name', 'Gagal Keranjang Kuning');
                })->count();
            
            // "kun kerkun lepas" (Dari status akun ATAU dari proses gagal kategori lepas)
            $akunKerkunLepas = \App\Models\Account::where('account_status', 'KERANJANG_LEPAS')->count();
            
            // "kerkun berhasil"
            $kerkunBerhasil = \App\Models\YellowCartProcess::where('status', 'SUCCESS')->count();

            // "Total akun bermasalah"
            $akunBermasalah = \App\Models\Account::where(function($query) {
                $query->whereHas('yellowCartProcesses', function($q) {
                    $q->where('status', 'FAILED');
                })
                ->orWhereHas('stockChecks', function($q) {
                    $q->whereIn('status', ['KERANJANG_LEPAS', 'BANNED', 'GANTI_DEVICE']);
                })
                ->orWhereHas('verifications', function($q) {
                    $q->where('status', 'INVALID');
                })
                ->orWhereNotIn('account_status', ['ACTIVE', 'LOGOUT']);
            })->count();

            return view('dashboard.staff', compact(
                'regions', 'totalAkun', 'totalAkunAktif', 'akunDiproses', 'akunGagalKerkun', 'akunKerkunLepas', 'kerkunBerhasil', 'akunBermasalah'
            ));
        } elseif ($user->hasRole('operasional')) {
            $akunMasuk = \App\Models\OperationalProcess::where('pic_user_id', $user->id)
                ->where('status', 'SENT')
                ->count();
                
            $onProgress = \App\Models\OperationalProcess::where('pic_user_id', $user->id)
                ->whereIn('status', ['RECEIVED', 'ON_PROGRESS'])
                ->count();
                
            $selesai = \App\Models\OperationalProcess::where('pic_user_id', $user->id)
                ->whereIn('status', ['COMPLETED', 'RETURNED'])
                ->count();
                
            $totalAkunIklan = \App\Models\Account::where('is_advertised', true)->count();
            
            // Chart Data: Tren Penyelesaian (7 Hari Terakhir)
            $weeklyCompletedData = [];
            $weeklyCompletedLabels = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = \Carbon\Carbon::today()->subDays($i);
                $weeklyCompletedLabels[] = $date->format('d M');
                $weeklyCompletedData[] = \App\Models\OperationalProcess::where('pic_user_id', $user->id)
                    ->whereIn('status', ['COMPLETED', 'RETURNED'])
                    ->whereDate('updated_at', $date)
                    ->count();
            }

            return view('dashboard.operasional', compact('akunMasuk', 'onProgress', 'selesai', 'totalAkunIklan', 'weeklyCompletedLabels', 'weeklyCompletedData'));
        } elseif ($user->hasRole('hr')) {
            $totalAkun = \App\Models\Account::count();
            
            // Total akun tersedia
            $akunTersedia = \App\Models\Account::whereHas('verifications', function($q) {
                $q->where('status', 'VALID');
            })->whereDoesntHave('distributions', function($q) {
                $q->where('status', 'DISTRIBUTED');
            })->count();
            
            // Total akun dengan pemegang
            $akunPemegang = \App\Models\Account::whereHas('distributions', function($q) {
                $q->where('status', 'DISTRIBUTED');
            })->count();
            
            // Total akun rusak / bermasalah
            $akunRusak = \App\Models\Account::where(function($query) {
                $query->whereHas('yellowCartProcesses', function($q) {
                    $q->where('status', 'FAILED');
                })
                ->orWhereHas('stockChecks', function($q) {
                    $q->whereIn('status', ['KERANJANG_LEPAS', 'BANNED', 'GANTI_DEVICE']);
                })
                ->orWhereHas('verifications', function($q) {
                    $q->where('status', 'INVALID');
                })
                ->orWhereNotIn('account_status', ['ACTIVE', 'LOGOUT']);
            })->count();
            
            // Akun kerkun berhasil
            $kerkunBerhasil = \App\Models\YellowCartProcess::where('status', 'SUCCESS')->count();
            
            // Akun kerkun lepas
            $kerkunLepas = \App\Models\Account::where('account_status', 'KERANJANG_LEPAS')->count();

            // Chart Data: Status Akun
            $statusCounts = \App\Models\Account::selectRaw('account_status, count(*) as total')
                ->groupBy('account_status')
                ->pluck('total', 'account_status')
                ->toArray();
                
            // Chart Data: Akun Iklan
            $iklanCounts = [
                'Sudah Iklan' => \App\Models\Account::where('is_advertised', true)->count(),
                'Belum Iklan' => \App\Models\Account::where('is_advertised', false)->count(),
            ];

            return view('dashboard.hr', compact(
                'totalAkun', 'akunTersedia', 'akunPemegang', 'akunRusak', 'kerkunBerhasil', 'kerkunLepas', 'statusCounts', 'iklanCounts'
            ));
        }

        return view('dashboard');
    }
}
