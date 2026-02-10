<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\GatewayController;

Route::get('/', [GatewayController::class, 'index']);

Route::post('/process', [GatewayController::class, 'process'])->name('process');

Route::get('/upload', [PdfController::class, 'show']);
Route::post('/upload', [PdfController::class, 'upload'])->name('pdf.upload');