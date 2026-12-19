<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesertaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::resource('peserta', PesertaController::class)->parameters(['peserta' => 'peserta'])->middleware('ceklogin');


require __DIR__.'/auth.php';
require __DIR__.'/tiket.php';
require __DIR__.'/webevent.php';
require __DIR__.'/pembicara.php';

Route::get('/api/tiket', function () {
    return \App\Models\Tiket::all();
});

Route::get('/api/events', function () {
    return \App\Models\Event::all();
});
// Endpoint API untuk praktikum deployment
Route::get('/api/peserta', function () {
    return \App\Models\Peserta::all();
});
