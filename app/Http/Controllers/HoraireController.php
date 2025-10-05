<?php

namespace App\Http\Controllers;

use App\Models\Horaire;
use App\Models\Navire;
use App\Http\Requests\StoreHoraireRequest;
use App\Http\Requests\UpdateHoraireRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class HoraireController extends Controller
{
    /**
     * Display a listing of the resource with optional filtering.
     */
    public function index(Request $request): View
    {
        $query = Horaire::with('navire');
        
        // Apply filters if provided
        if ($request->filled('navire_id')) {
            $query->where('navire_id', $request->navire_id);
        }
        
        if ($request->filled('date_from')) {
            if ($request->filled('date_to')) {
                // Date range filtering
                $query->whereBetween('date', [$request->date_from, $request->date_to]);
            } else {
                // Single date filtering
                $query->whereDate('date', $request->date_from);
            }
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('remarks', 'like', "%{$search}%")
                  ->orWhereHas('navire', function ($navireQuery) use ($search) {
                      $navireQuery->where('nom', 'like', "%{$search}%");
                  });
            });
        }
        
        // Order by date and time
        $horaires = $query->orderedByDateTime('asc')
                         ->paginate(50)
                         ->withQueryString();
        
        // Group schedules by date for timeline view
        $groupedHoraires = $horaires->groupBy('date');
        
        // Get all navires for filter dropdown
        $navires = Navire::select('id', 'nom', 'type')
                        ->orderBy('nom')
                        ->get();
        
        // Get operation types and statuses for filters
        $operationTypes = Horaire::getOperationTypes();
        $statuses = Horaire::getStatuses();
        
        return view('navires.horaires.index', compact(
            'horaires',
            'groupedHoraires',
            'navires',
            'operationTypes',
            'statuses'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        // Get all navires for the dropdown
        $navires = Navire::select('id', 'nom', 'type')
                        ->orderBy('nom')
                        ->get();
        
        // Get operation types for the form
        $operationTypes = Horaire::getOperationTypes();
        
        // Pre-select navire if provided in query
        $selectedNavireId = $request->get('navire_id');
        
        return view('navires.horaires.create', compact(
            'navires',
            'operationTypes',
            'selectedNavireId'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHoraireRequest $request): RedirectResponse
    {
        try {
            // Handle the nested dates structure from the form
            $dates = $request->input('dates', []);
            $navireId = $request->input('navire_id');
            
            $createdCount = 0;
            
            foreach ($dates as $dateData) {
                $date = $dateData['date'];
                $slots = $dateData['slots'] ?? [];
                
                foreach ($slots as $slot) {
                    Horaire::create([
                        'navire_id' => $navireId,
                        'date' => $date,
                        'time' => $slot['time'],
                        'type' => $slot['type'],
                        'description' => $slot['description'],
                        'location' => $request->input('location'),
                        'remarks' => $request->input('remarks'),
                        'status' => 'planned',
                        'estimated_duration' => $slot['estimated_duration'] ?? null,
                    ]);
                    $createdCount++;
                }
            }
            
            return redirect()
                ->route('navires.horaires.index')
                ->with('success', "Fiche horaire créée avec succès! {$createdCount} créneaux ajoutés.");
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Horaire $horaire): View
    {
        // Load the navire relationship
        $horaire->load('navire');
        
        // Get all navires for the dropdown
        $navires = Navire::select('id', 'nom', 'type')
                        ->orderBy('nom')
                        ->get();
        
        // Get operation types for the form
        $operationTypes = Horaire::getOperationTypes();
        
        // Get statuses for the form
        $statuses = Horaire::getStatuses();
        
        return view('navires.horaires.edit', compact(
            'horaire',
            'navires',
            'operationTypes',
            'statuses'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHoraireRequest $request, Horaire $horaire): RedirectResponse
    {
        try {
            $horaire->update($request->validated());
            
            return redirect()
                ->route('navires.horaires.index')
                ->with('success', 'Fiche horaire mise à jour avec succès!');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Horaire $horaire): RedirectResponse
    {
        try {
            $navireNom = $horaire->navire->nom;
            $date = \Carbon\Carbon::parse($horaire->date)->format('d/m/Y');
            $time = $horaire->time;
            
            $horaire->delete();
            
            return redirect()
                ->route('navires.horaires.index')
                ->with('success', "Créneau supprimé: {$navireNom} - {$date} à {$time}");
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Get schedules for a specific navire (AJAX endpoint).
     */
    public function getByNavire(Request $request, Navire $navire): JsonResponse
    {
        $query = $navire->horaires();
        
        // Apply date filter if provided
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->dateRange($request->date_from, $request->date_to);
        }
        
        $horaires = $query->orderedByDateTime('asc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $horaires->map(function ($horaire) {
                return [
                    'id' => $horaire->id,
                    'date' => $horaire->date->format('Y-m-d'),
                    'time' => $horaire->time,
                    'type' => $horaire->type,
                    'formatted_type' => $horaire->formatted_type,
                    'description' => $horaire->description,
                    'location' => $horaire->location,
                    'status' => $horaire->status,
                    'formatted_status' => $horaire->formatted_status,
                    'estimated_duration' => $horaire->estimated_duration,
                    'formatted_date_time' => $horaire->formatted_date_time,
                ];
            })
        ]);
    }

    /**
     * Update schedule status (AJAX endpoint).
     */
    public function updateStatus(Request $request, Horaire $horaire): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:planned,in_progress,completed,cancelled'
        ]);
        
        try {
            $horaire->update(['status' => $request->status]);
            
            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès',
                'status' => $horaire->status,
                'formatted_status' => $horaire->formatted_status
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete schedules (AJAX endpoint).
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:horaires,id'
        ]);
        
        try {
            $count = Horaire::whereIn('id', $request->ids)->delete();
            
            return response()->json([
                'success' => true,
                'message' => "{$count} créneaux supprimés avec succès"
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }
}
