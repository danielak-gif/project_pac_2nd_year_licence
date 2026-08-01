<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalyseEscaleController;
use App\Http\Controllers\SendingFileController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::post('/analyse-escale', [AnalyseEscaleController::class, 'store']);

Route::post('/sending_file', [SendingFileController::class, 'upload']);

Route::post('/csv', [App\Http\Controllers\ProjectController::class, 'store']);