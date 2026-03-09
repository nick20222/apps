<?php

use App\Http\Controllers\QuizBuilderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QuizBuilderController::class, 'index'])->name('quiz-builder.index');
Route::post('/quiz-builder', [QuizBuilderController::class, 'store'])->name('quiz-builder.store');
Route::post('/quiz-builder/generate', [QuizBuilderController::class, 'generate'])->name('quiz-builder.generate');
