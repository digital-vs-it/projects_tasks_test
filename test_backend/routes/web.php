<?php

use Illuminate\Support\Facades\Route;

Route::fallback(function () {
    return response()->json(['message' => 'Route not found', 'success' => false], 404);
})->name('fallback');
