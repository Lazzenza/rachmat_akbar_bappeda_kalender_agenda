<?php

use App\Http\Controllers\AgendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('agenda.index');
});

Route::get('/agenda', function () {
    return view('agenda');
})->name('agenda.index');

Route::get('/api/agendas', [AgendaController::class, 'index'])->name('agendas.index');
