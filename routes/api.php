<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\Branches\BranchApiController;
use App\Http\Controllers\Api\v1\Auth\AuthApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthApiController::class, 'login']);
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::post('/refresh', [AuthApiController::class, 'refresh']);
    Route::get('/profile', [AuthApiController::class, 'userProfile']);
});

Route::middleware('auth:api')->prefix('v1')->group(function () {
    Route::get('/branches', [BranchApiController::class, 'index']);
    Route::post('/branches', [BranchApiController::class, 'store']);
    Route::get('/branches/{id}', [BranchApiController::class, 'show']);
    Route::put('/branch/{id}', [BranchApiController::class, 'update']);
    Route::delete('/branch/{id}', [BranchApiController::class, 'destroy']);
});
