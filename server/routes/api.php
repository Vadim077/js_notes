<?php

use App\Http\Controllers\Api\NoteController;
use Illuminate\Support\Facades\Route;

Route::apiResource('notes', NoteController::class)->only([
    'index',
    'store',
    'update',
    'destroy',
]);
