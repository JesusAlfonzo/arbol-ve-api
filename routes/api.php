<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiProxyController;
use App\Http\Controllers\WebsiteController;

Route::post('/chat', [AiProxyController::class, 'sendMessage']);

// Permite un máximo de 10 peticiones por minuto por dirección IP
Route::post('/chat', [AiProxyController::class, 'sendMessage'])->middleware('throttle:10,1');

Route::get('/websites', [WebsiteController::class, 'getWebsites']);