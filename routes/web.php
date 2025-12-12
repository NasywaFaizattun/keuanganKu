<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TabunganController;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\IsAdmin;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/signup', [UserController::class, 'register'])->name('signup.register');
Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/home', [UserController::class, 'tabungan'])->middleware('auth')->name('home');

Route::prefix('/pemasukan')->name('pemasukan.')->group(function(){
    Route::get('/', [IncomeController::class, 'index'])->name('index');
    Route::get('/create', [IncomeController::class, 'create'])->name('create');
    Route::post('/store', [IncomeController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [IncomeController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [IncomeController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [IncomeController::class, 'destroy'])->name('delete');
});

Route::prefix('/pengeluaran')->name('pengeluaran.')->group(function(){
    Route::get('/', [ExpenController::class, 'index'])->name('index');
    Route::get('/create', [ExpenController::class, 'create'])->name('create');
    Route::post('/store', [ExpenController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ExpenController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [ExpenController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ExpenController::class, 'destroyUser'])->name('delete');
});

Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');

Route::prefix('user')->name('tabungan.')->group(function () {
    Route::get('/tabungan', [TabunganController::class, 'index'])->name('index');
    Route::post('/tabungan', [TabunganController::class, 'store'])->name('store');
    Route::post('/tabungan/{tabungan}/nabung', [TabunganController::class, 'nabung'])->name('nabung');
});

Route::middleware(IsAdmin::class)->prefix('/admin')->name('admin.')->group(function(){
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');

    Route::prefix('/pemasukan')->name('pemasukan.')->group(function(){
        Route::get('/chart-income', [IncomeController::class, 'dataIncomeChart'])->name('chart.income');
        Route::get('/index', [IncomeController::class, 'index2'])->name('index2');
        Route::delete('/delete/{id}', [IncomeController::class, 'destroyAdmin'])->name('delete');
        Route::get('/export', [IncomeController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [IncomeController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [IncomeController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [IncomeController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export-pdf', [IncomeController::class, 'exportIncomePdf'])->name('income_export.pdf');
    });

    Route::prefix('/pengeluaran')->name('pengeluaran.')->group(function(){
        Route::get('/index', [ExpenController::class, 'index2'])->name('index2');
        Route::delete('/delete/{id}', [ExpenController::class, 'destroy'])->name('delete');
        Route::get('/export', [ExpenController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [ExpenController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ExpenController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ExpenController::class, 'deletePermanent'])->name('delete_permanent');
    });

    Route::get('/laporan', [ReportController::class, 'index2'])->name('laporan.index');
    Route::get('/export', [ReportController::class, 'exportExcel'])->name('export');

    Route::prefix('user')->name('tabungan.')->group(function () {
        Route::get('/tabungan', [TabunganController::class, 'index2'])->name('index');
        Route::delete('/delete/{id}', [TabunganController::class, 'destroy'])->name('delete');
        Route::get('/tabungan/{id}', [TabunganController::class, 'showUserTabungan'])->name('tabungan.user');
        Route::get('/export', [TabunganController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [TabunganController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [TabunganController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [TabunganController::class, 'deletePermanent'])->name('delete_permanent');
    });

});
