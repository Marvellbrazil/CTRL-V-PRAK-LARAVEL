<?php

use App\Http\Controllers\PesertaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/peserta');
});

Route::resource('peserta', PesertaController::class);
