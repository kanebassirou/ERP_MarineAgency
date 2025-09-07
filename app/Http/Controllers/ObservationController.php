<?php

namespace App\Http\Controllers;

use App\Models\Observation;
use App\Models\Navire;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ObservationController extends Controller
{
    /**
     * Display a listing of the observations.
     */
    public function index(Request $request): View
    {
        $query = Observation::with('navire');

        // Filter by navire if specified
        if ($request->filled('navire_id')) {
            $query->where('navire_id', $request->navire_id);
        }

        // Filter by type if specified
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by date range if specified
        if ($request->filled('date_from')) {
            $query->whereDate('entry_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('entry_date', '<=', $request->date_to);
        }

        // Order by most recent first
        $observations = $query->orderByDateTime('desc')->paginate(15);

        // Get navires for filter dropdown
        $navires = Navire::orderBy('nom')->get();

        // Get available types
        $types = Observation::getTypes();

        return view('navires.observations.index', compact('observations', 'navires', 'types'));
    }

    /**
     * Show the form for creating a new observation.
     */
    public function create(): View
    {
        $navires = Navire::orderBy('nom')->get();
        $types = Observation::getTypes();

        return view('navires.observations.create', compact('navires', 'types'));
    }

    /**
     * Store a newly created observation in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ship_id' => 'required|exists:navires,id',
            'entry_date' => 'required|date',
            'observations' => 'nullable|array',
            'observations.*.time' => 'required_with:observations|string',
            'observations.*.title' => 'required_with:observations|string|max:255',
            'observations.*.description' => 'required_with:observations|string',
            'remarks' => 'nullable|array',
            'remarks.*.time' => 'required_with:remarks|string',
            'remarks.*.title' => 'required_with:remarks|string|max:255',
            'remarks.*.description' => 'required_with:remarks|string',
        ]);

        // Store observations
        if (!empty($validated['observations'])) {
            foreach ($validated['observations'] as $observation) {
                Observation::create([
                    'navire_id' => $validated['ship_id'],
                    'entry_date' => $validated['entry_date'],
                    'time' => $observation['time'],
                    'type' => 'observation',
                    'title' => $observation['title'],
                    'description' => $observation['description'],
                ]);
            }
        }

        // Store remarks
        if (!empty($validated['remarks'])) {
            foreach ($validated['remarks'] as $remark) {
                Observation::create([
                    'navire_id' => $validated['ship_id'],
                    'entry_date' => $validated['entry_date'],
                    'time' => $remark['time'],
                    'type' => 'remark',
                    'title' => $remark['title'],
                    'description' => $remark['description'],
                ]);
            }
        }

        return redirect()->route('navires.observations.index')
                         ->with('success', 'Les observations et remarques ont été enregistrées avec succès.');
    }

    /**
     * Display the specified observation.
     */
    public function show(Observation $observation): View
    {
        $observation->load('navire');
        
        return view('navires.observations.show', compact('observation'));
    }

    /**
     * Show the form for editing the specified observation.
     */
    public function edit($id): View
    {
        // For edit, we need to get all observations/remarks for the same navire and entry_date
        $firstObservation = Observation::findOrFail($id);
        
        $observations = Observation::where('navire_id', $firstObservation->navire_id)
                                   ->where('entry_date', $firstObservation->entry_date)
                                   ->orderBy('time')
                                   ->get();
        
        $navires = Navire::orderBy('nom')->get();
        $types = Observation::getTypes();

        return view('navires.observations.edit', compact('observations', 'navires', 'types', 'id'));
    }

    /**
     * Update the specified observation in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $firstObservation = Observation::findOrFail($id);
        
        $validated = $request->validate([
            'ship_id' => 'required|exists:navires,id',
            'entry_date' => 'required|date',
            'observations' => 'nullable|array',
            'observations.*.time' => 'required_with:observations|string',
            'observations.*.title' => 'required_with:observations|string|max:255',
            'observations.*.description' => 'required_with:observations|string',
            'remarks' => 'nullable|array',
            'remarks.*.time' => 'required_with:remarks|string',
            'remarks.*.title' => 'required_with:remarks|string|max:255',
            'remarks.*.description' => 'required_with:remarks|string',
        ]);

        // Delete existing observations/remarks for this navire and date
        Observation::where('navire_id', $firstObservation->navire_id)
                   ->where('entry_date', $firstObservation->entry_date)
                   ->delete();

        // Store updated observations
        if (!empty($validated['observations'])) {
            foreach ($validated['observations'] as $observation) {
                Observation::create([
                    'navire_id' => $validated['ship_id'],
                    'entry_date' => $validated['entry_date'],
                    'time' => $observation['time'],
                    'type' => 'observation',
                    'title' => $observation['title'],
                    'description' => $observation['description'],
                ]);
            }
        }

        // Store updated remarks
        if (!empty($validated['remarks'])) {
            foreach ($validated['remarks'] as $remark) {
                Observation::create([
                    'navire_id' => $validated['ship_id'],
                    'entry_date' => $validated['entry_date'],
                    'time' => $remark['time'],
                    'type' => 'remark',
                    'title' => $remark['title'],
                    'description' => $remark['description'],
                ]);
            }
        }

        return redirect()->route('navires.observations.index')
                         ->with('success', 'Les observations et remarques ont été mises à jour avec succès.');
    }

    /**
     * Remove the specified observation from storage.
     */
    public function destroy(Observation $observation): RedirectResponse
    {
        $observation->delete();

        return redirect()->route('navires.observations.index')
                         ->with('success', 'L\'observation a été supprimée avec succès.');
    }

    /**
     * Get observations for a specific navire (API endpoint).
     */
    public function getByNavire(Request $request, Navire $navire)
    {
        $observations = $navire->observations()
                              ->orderByDateTime('desc')
                              ->get();

        return response()->json($observations);
    }

    /**
     * Get observations for a specific date range (API endpoint).
     */
    public function getByDateRange(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'navire_id' => 'nullable|exists:navires,id',
            'type' => 'nullable|in:observation,remark'
        ]);

        $query = Observation::with('navire')
                           ->dateRange($request->start_date, $request->end_date);

        if ($request->filled('navire_id')) {
            $query->where('navire_id', $request->navire_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $observations = $query->orderByDateTime('desc')->get();

        return response()->json($observations);
    }
}
