<?php

use App\Http\Controllers\CodeQualityController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CodeQualityController::class, 'index']);
Route::post('/grade', [CodeQualityController::class, 'gradeSubmission']);
Route::get('/grade/reset',  [CodeQualityController::class, 'resetGrade']);
