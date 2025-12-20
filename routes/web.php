<?php

use App\Http\Controllers\BpjsController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\IcdController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'login'])->name('login');
    Route::post('login-post', [LoginController::class, 'loginPost'])->name('login-post');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [MainController::class, 'home'])->name('home');
    Route::get('icd', [MainController::class, 'icd'])->name('icd');
    Route::get('diagnosis', [DiagnosisController::class, 'diagnosis'])->name('diagnosis');
    Route::get('diagnosis/search', [DiagnosisController::class, 'search'])->name('diagnosis.search');

    // CATATAN KHUSUS
    Route::get('catatan', [DiagnosisController::class, 'catatan'])->name('catatan');
    Route::post('catatan-create', [DiagnosisController::class, 'catatanCreate'])->name('catatan-create');
    Route::post('catatan-update', [DiagnosisController::class, 'catatanUpdate'])->name('catatan-update');
    Route::post('catatan-delete', [DiagnosisController::class, 'catatanDelete'])->name('catatan-delete');


    //ICD Data
    Route::post('icd-create', [IcdController::class, 'icdCreate'])->name('icd-create');
    Route::post('icd-update', [IcdController::class, 'icdUpdate'])->name('icd-update');
    Route::post('icd-delete', [IcdController::class, 'icdDelete'])->name('icd-delete');
});
