<?php
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    // Calendário de eventos (CRUD)
    Route::get('/index-evento', [EventoController::class, 'index'])->name('evento.index');
    Route::post('/store-evento', [EventoController::class, 'store'])->name('evento.store');
    Route::put('/update-evento/{eventoSelecionado}', [EventoController::class, 'update'])->name('evento.update');
    Route::delete('/destroy-evento/{eventoSelecionado}', [EventoController::class, 'destroy'])->name('evento.destroy');

    // Rotas do Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
