<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReportApiController;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Facades\Route;

// Public Authentication Endpoint
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// Public Read Endpoints (Week 13 - Consume API)
Route::get('/reports', [ReportApiController::class, 'index'])->name('api.reports.index');
Route::get('/reports/{report}', [ReportApiController::class, 'show'])->name('api.reports.show');
Route::get('/categories', function () {
    return response()->json([
        'data' => Category::orderBy('name')->get(['id', 'name', 'description']),
    ], 200);
})->name('api.categories.index');
Route::get('/locations', function () {
    return response()->json([
        'data' => Location::orderBy('building')->get(['id', 'building', 'floor', 'room']),
    ], 200);
})->name('api.locations.index');

// Protected Endpoints with JWT Middleware
Route::middleware('jwt')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/reports', [ReportApiController::class, 'store'])->name('api.reports.store');
    Route::put('/reports/{report}', [ReportApiController::class, 'update'])->name('api.reports.update');
    Route::patch('/reports/{report}', [ReportApiController::class, 'update'])->name('api.reports.patch');
    Route::delete('/reports/{report}', [ReportApiController::class, 'destroy'])->name('api.reports.destroy');
});
