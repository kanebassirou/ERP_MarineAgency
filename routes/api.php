<?php

use App\Http\Controllers\ContractTypeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AgendaController;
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

Route::prefix('/rh-paie/contract-types')->group(function () {
    Route::get('/', [ContractTypeController::class, 'index']);
    Route::get('/{id}', [ContractTypeController::class, 'show']);
    Route::post('/', [ContractTypeController::class, 'store']);
    Route::put('/{id}', [ContractTypeController::class, 'update']);
    Route::delete('/{id}', [ContractTypeController::class, 'destroy']);
});

Route::prefix('employees')->group(function () {
    Route::get('/', [EmployeeController::class, 'index']);
    Route::get('/{id}', [EmployeeController::class, 'show']);
    Route::post('/', [EmployeeController::class, 'store']);
    Route::put('/{id}', [EmployeeController::class, 'update']);
    Route::delete('/{id}', [EmployeeController::class, 'destroy']);
});




Route::prefix('agenda')->group(function () {
    // API pour les notifications
    Route::get('/notifications/{userId}', [AgendaController::class, 'getNotifications']);
    Route::patch('/notifications/{notification}/lire', [AgendaController::class, 'marquerNotificationLue']);
    
    // API pour obtenir les tâches par statut
    Route::get('/taches/statut/{statut}', function($statut) {
        return response()->json(
            \App\Models\Tache::with(['employe', 'assigneur'])
                ->where('statut', $statut)
                ->get()
        );
    });
    
    // API pour obtenir les tâches d'un employé
    Route::get('/taches/employe/{employeId}', function($employeId) {
        return response()->json(
            \App\Models\Tache::with(['employe', 'assigneur'])
                ->where('employe_id', $employeId)
                ->get()
        );
    });
    
    // Statistiques en temps réel
    Route::get('/stats', function() {
        return response()->json([
            'total' => \App\Models\Tache::count(),
            'en_attente' => \App\Models\Tache::where('statut', 'en_attente')->count(),
            'en_cours' => \App\Models\Tache::where('statut', 'en_cours')->count(),
            'terminee' => \App\Models\Tache::where('statut', 'terminee')->count(),
            'par_priorite' => [
                'basse' => \App\Models\Tache::where('priorite', 'basse')->count(),
                'normale' => \App\Models\Tache::where('priorite', 'normale')->count(),
                'haute' => \App\Models\Tache::where('priorite', 'haute')->count(),
                'urgente' => \App\Models\Tache::where('priorite', 'urgente')->count(),
            ]
        ]);
    });
});
