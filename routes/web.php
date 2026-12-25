<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // SHARED ROUTES (STAFF, HR & OPERASIONAL)
    Route::group(['middleware' => ['role:staff_akun|hr|operasional']], function () {
        Route::get('/accounts', \App\Livewire\Staff\Account\Index::class)->name('staff.accounts.index');
    });

    // STAFF AKUN ROUTES
    Route::group(['middleware' => ['role:staff_akun']], function () {
        Route::get('/staff/operational/sent', \App\Livewire\Staff\Operational\Sent::class)->name('staff.operational.sent');
        Route::get('/staff/operational/returned', \App\Livewire\Staff\Operational\Returned::class)->name('staff.operational.returned');
        
        Route::get('/staff/yellow-cart', \App\Livewire\Staff\YellowCart\Index::class)->name('staff.yellow-cart.index');
        Route::get('/staff/yellow-cart/{id}', \App\Livewire\Staff\YellowCart\Process::class)->name('staff.yellow-cart.process');
        Route::get('/staff/yellow-cart-rejected', \App\Livewire\Staff\YellowCart\Rejected::class)->name('staff.yellow-cart.rejected');
    });

    // OPERASIONAL ROUTES
    Route::group(['middleware' => ['role:operasional']], function () {
        Route::get('/operasional/incoming', \App\Livewire\Operasional\Incoming\Index::class)->name('operasional.incoming.index');
        Route::get('/operasional/processing', \App\Livewire\Operasional\Processing\Index::class)->name('operasional.processing.index');
        Route::get('/operasional/completed', \App\Livewire\Operasional\Completed\Index::class)->name('operasional.completed.index');
    });

    // HR ROUTES
    Route::group(['middleware' => ['role:hr']], function () {
        Route::get('/accounts/{id}/edit', \App\Livewire\Staff\Account\Edit::class)->name('staff.accounts.edit');
        
        Route::get('/hr/stock', \App\Livewire\Hr\Stock\Index::class)->name('hr.stock.index');
        Route::get('/hr/verification', \App\Livewire\Hr\Verification\Index::class)->name('hr.verification.index');
        Route::get('/hr/distribution', \App\Livewire\Hr\Distribution\Index::class)->name('hr.distribution.index');
        Route::get('/hr/problematic', \App\Livewire\Hr\Problematic\Index::class)->name('hr.problematic.index');
    });

    // SUPER ADMIN ROUTES
    Route::group(['middleware' => ['role:super_admin']], function () {
        Route::get('/super-admin/users', \App\Livewire\SuperAdmin\User\Index::class)->name('super-admin.users.index');
        Route::get('/super-admin/regions', \App\Livewire\SuperAdmin\Region\Index::class)->name('super-admin.regions.index');
    });
});

require __DIR__.'/auth.php';
