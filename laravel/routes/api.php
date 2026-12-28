<?php

/**
 * JSON API routes (mounted at /api by bootstrap/app.php — not duplicated here).
 *
 * Implicit route binding: {property} resolves App\Models\Property by id.
 * A missing id triggers ModelNotFoundException → 404 JSON in bootstrap/app.php.
 */

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/projects', [ProjectController::class, 'index']);

Route::get('/properties', [PropertyController::class, 'index']);
Route::post('/properties', [PropertyController::class, 'store']);
Route::get('/properties/{property}', [PropertyController::class, 'show']);
Route::match(['put', 'patch'], '/properties/{property}', [PropertyController::class, 'update']);
Route::delete('/properties/{property}', [PropertyController::class, 'destroy']);
