<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontController;
use App\Http\Controllers\Backend\{
    IniciController, NoticiaController
};

Route::get('/', [FrontController::class, 'index'])->name('frontend.inici.index');

Auth::routes(['register' => false, 'reset' => false]);

Route::middleware(['auth'])->prefix('backend')->name('backend.')->group(function () {
    Route::get('/inici', [IniciController::class, 'index'])->name('inici.index');

    Route::resource('noticies', NoticiaController::class)->parameters(['noticies' => 'noticia'])->except(['show']);
});
