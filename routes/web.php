<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('profil');
});

use App\Http\Controllers\SkillController;
use App\Http\Controllers\ContactController;

Route::get('/profil', [SkillController::class, 'index']);
Route::post('/skill', [SkillController::class, 'store']);
Route::delete('/skill/{id}', [SkillController::class, 'destroy']);

// Contact form routes
Route::post('/contact', [ContactController::class, 'store']);
Route::get('/admin', [ContactController::class, 'index']);
Route::delete('/admin/contact/{id}', [ContactController::class, 'destroy']);
