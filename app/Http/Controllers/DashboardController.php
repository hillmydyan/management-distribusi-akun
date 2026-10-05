<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->hasRole('staff_akun')) {
            return view('dashboard.staff');
        } elseif ($user->hasRole('operasional')) {
            return view('dashboard.operasional');
        } elseif ($user->hasRole('hr')) {
            return view('dashboard.hr');
        }

        return view('dashboard');
    }
}
