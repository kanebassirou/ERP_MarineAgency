<?php

use App\Http\Controllers\ContractTypeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('contract-type/contract-types')->group(function () {
    Route::get('/', [ContractTypeController::class, 'index']);
    Route::get('/{id}', [ContractTypeController::class, 'show']);
    Route::post('/', [ContractTypeController::class, 'store']);       // création
    Route::put('/{id}', [ContractTypeController::class, 'update']);  // édition
    Route::delete('/{id}', [ContractTypeController::class, 'destroy']);
});

