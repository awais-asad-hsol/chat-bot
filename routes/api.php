<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatOllamaController;

Route::post('/chat', [ChatController::class, 'chat']);
Route::post('/chat-ollama', [ChatOllamaController::class, 'chat']);