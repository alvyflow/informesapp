<?php

use App\Http\Controllers\EmoncmsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function(){
Route::get('/dashboard',[ViewController::class, 'community_summary'])->name('dashboard');
Route::get('/results',[ViewController::class, 'results'])->name('results');

// informes para la comunidad
Route::post('/informe-anual', [EmoncmsController::class, 'create_report_temporal'])->name('report-comunidad-anual');
Route::post('/informe-mensual', [EmoncmsController::class, 'create_report_temporal'])->name('report-comunidad-mensual');



// informes para usuario específico
Route::post('/informe-usuario', [EmoncmsController::class, 'create_report_temporal_user'])->name('report-usuario-anual')->middleware('throttle:5,1');
Route::post('/informe-usuario-mensual', [EmoncmsController::class, 'create_report_temporal_user'])->name('report-usuario-mensual')->middleware('throttle:5,1');
Route::post('/report/usuario',[EmoncmsController::class, 'valores_energia_usuario_mensualizado'])->name('report-usuario')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
