<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Consert\ConcertController;
use App\Http\Controllers\Zone\ZoneController;
use App\Http\Controllers\Sale\SaleController;

Route::get('/', function () {
    if(Auth::guard('admin')->check()){
        return redirect()->route('admin.index');
    }
    return redirect()->route('admin.login');
});

Route::prefix('admin')->group(function () {

    Route::get('/login', [AuthController::class, 'loginPage'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');

        Route::get('/concerts', [ConcertController::class, 'index'])->name('admin.concerts');
        Route::get('/concerts/{concert}', [ConcertController::class, 'zones'])->name('admin.concerts.zones');
        Route::get('/admin/concerts/create', [ConcertController::class, 'create'])->name('admin.concerts.create');
        Route::post('/admin/concerts', [ConcertController::class, 'store'])->name('admin.concerts.store');
        Route::get('/admin/concerts/{concert}/edit', [ConcertController::class, 'edit'])->name('admin.concerts.edit');
        Route::post('/admin/concerts/{concert}/update', [ConcertController::class, 'update'])->name('admin.concerts.update');
        Route::delete('admin/concerts/{concert}/delete', [ConcertController::class, 'destroy'])->name('admin.concerts.destroy');


        Route::get('/admin/zones', [ZoneController::class, 'zoneAll'])->name('admin.zones');
        Route::get('admin/zones/{zone}/edit', [ZoneController::class, 'edit'])->name('admin.zones.edit');
        Route::put('admin/zones/{zone}/update', [ZoneController::class, 'update'])->name('admin.zones.update');
        Route::delete('admin/zones/{zone}/destroy', [ZoneController::class, 'destroy'])->name('admin.zones.destroy');

        Route::get('/admin/concerts/{concert}/zones', [ZoneController::class,'index'])->name('admin.concerts.zones');
        Route::get('/admin/zones/create', [ZoneController::class, 'create'])->name('admin.zones.create');
        Route::post('/admin/add/zones', [ZoneController::class, 'store'])->name('admin.add.zones');

        Route::get('/sales', [SaleController::class, 'index'])->name('admin.sales');

    });
});
