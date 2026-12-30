<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiContentController;
use App\Http\Controllers\Api\AiBusinessController;
use App\Http\Controllers\KnowledgeController;
use App\Http\Controllers\AILeadController;
             

Route::post(
    '/ai/generate-content',
    [AiContentController::class, 'generate']
);
Route::get(
    '/business/services',
    [AiBusinessController::class, 'services']
);
Route::get('/knowledge', [
    KnowledgeController::class,
    'index'
]);
Route::post('/ai/analyze-lead', [
    AILeadController::class,
    'analyze'
]);
