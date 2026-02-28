<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NoticiaController;

// La URL serà: elteudomini.com/api/noticies
Route::get('/noticies', [NoticiaController::class, 'index']);
Route::get('noticies/categoria/{categoria}', [NoticiaController::class, 'perCategoria']);
Route::get('/noticies/{id}', [NoticiaController::class, 'show']);
