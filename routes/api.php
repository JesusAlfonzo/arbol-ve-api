<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiProxyController;

Route::post('/chat', [AiProxyController::class, 'sendMessage']);