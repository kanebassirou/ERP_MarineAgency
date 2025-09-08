<?php

namespace App\Http\Controllers;

use App\Models\Observation;
use App\Models\Navire;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class ObservationController extends Controller
{
    /**
     * Display a listing of the observations.
     */
    public function index(Request $request): View
    {
        $query = Observation::with('navire');

        // Filter by navire if specified
        $query->when($request->filled('navire_id'), function ($q) use ($request) {
            return $q->where('navire_id', $request->navire_id);
        });

        // Filter by type if specified
        $query->when($request->filled('type'), function ($q) use ($request) {
            return $q->where('type', $request->type);
        });

        // Filter by date range
        $query->when($request->filled('date_from'), function ($q) use ($request) {
            return $q->whereDate('entry_date', '>=', $request->date_from);
        });

        $query->when($request->filled('date_to'), function ($q) use ($request) {
            return $q->whereDate('entry_date', '<=', $request->date_to);
        });

        // Free-text search across relevant fields
        $query->when($request->filled('q'), function ($q) use ($request) {
            $searchTerm = '%' . $request->q . '%';
            return $q->where(function ($query) use ($searchTerm) {
                $query->where('title', 'like', $searchTerm)
                    ->orWhere('description', 'like', $searchTerm)
                    ->orWhereHas('navire', function ($q) use ($searchTerm) {
                        $q->where('nom', 'like', $searchTerm);
                    });
            });
        });

        // Sorting
        $sortColumn = $request->get('sort', 'entry_date');
        $sortDirection = 'desc';

        // Parse sort parameter (format: column:direction)
        if (str_contains($sortColumn, ':')) {
            [$sortColumn, $sortDirection] = explode(':', $sortColumn);
        }

        // Validate sort column
        $allowedSortColumns = ['entry_date', 'time', 'type', 'title', 'created_at'];
        if (!in_array($sortColumn, $allowedSortColumns)) {
            $sortColumn = 'entry_date';
        }

        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query->orderBy($sortColumn, $sortDirection);

        // Secondary sort by time for same dates
        if ($sortColumn !== 'time') {
            $query->orderBy('time', $sortDirection);
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 15, 25, 50]) ? $perPage : 15;

        $observations = $query->paginate($perPage);
        $observations->appends($request->query());

        // Get navires for filter dropdown
        $navires = Navire::orderBy('nom')->get();

        // Get available types
        $types = Observation::getTypes();

        // Pass current filters to view
        $filters = $request->only(['navire_id', 'type', 'date_from', 'date_to', 'q', 'sort', 'per_page']);

        return view('navires.observations.index', compact('observations', 'navires', 'types', 'filters'));
    }

    /**
     * Show the form for creating a new observation.
     */
    public function create(Request $request): View
    {
        // Get all navires for the selector
        $navires = Navire::orderBy('nom')->get();

        // Get available types
        $types = Observation::getTypes();

        // Check for preselected navire from query string
        $selectedNavireId = $request->get('navire_id');
        $selectedNavire = null;

        if ($selectedNavireId && is_numeric($selectedNavireId)) {
            $selectedNavire = Navire::find($selectedNavireId);
        }

        return view('navires.observations.create', compact('navires', 'types', 'selectedNavire'));
    }

    /**
     * Store a newly created observation in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'navire_id' => ['required', 'integer', 'exists:navires,id'],
            'type' => ['required', 'string', Rule::in(['observation', 'remark'])],
            'entry_date' => ['required', 'date'],
            'time' => ['required', 'string', 'regex:/^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        $observation = Observation::create($validated);

        return redirect()
            ->route('navires.observations.show', $observation)
            ->with('success', 'L\'observation/remarque a été créée avec succès.');
    }

    /**
     * Display the specified observation.
     */
    public function show($id): View
    {
        $observation = Observation::with('navire')->findOrFail($id);

        return view('navires.observations.show', compact('observation'));
    }

    /**
     * Show the form for editing the specified observation.
     */
    public function edit($id): View
    {
        $observation = Observation::with('navire')->findOrFail($id);

        // Get all navires for possible reassignment
        $navires = Navire::orderBy('nom')->get();

        // Get available types
        $types = Observation::getTypes();

        return view('navires.observations.edit', compact('observation', 'navires', 'types'));
    }

    /**
     * Update the specified observation in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $observation = Observation::findOrFail($id);

        $validated = $request->validate([
            'navire_id' => ['required', 'integer', 'exists:navires,id'],
            'type' => ['required', 'string', Rule::in(['observation', 'remark'])],
            'entry_date' => ['required', 'date'],
            'time' => ['required', 'string', 'regex:/^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            // Validate operational remarks if present
            'remarks' => ['nullable', 'array'],
            'remarks.*.time' => ['required_with:remarks.*', 'string', 'regex:/^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/'],
            'remarks.*.title' => ['required_with:remarks.*', 'string', 'max:255'],
            'remarks.*.description' => ['required_with:remarks.*', 'string', 'max:2000'],
        ]);

        // Update the main observation
        $observation->update($validated);

        // Handle operational remarks (create as new remark entries)
        $createdRemarksCount = 0;
        if ($request->has('remarks') && is_array($request->remarks)) {
            foreach ($request->remarks as $remarkData) {
                // Skip empty or incomplete remarks
                if (empty($remarkData['time']) || empty($remarkData['title']) || empty($remarkData['description'])) {
                    continue;
                }

                // Create new operational remark
                $newRemark = Observation::create([
                    'navire_id' => $validated['navire_id'],
                    'type' => 'remark',
                    'entry_date' => $validated['entry_date'],
                    'time' => $remarkData['time'],
                    'title' => $remarkData['title'],
                    'description' => $remarkData['description'],
                ]);

                $createdRemarksCount++;
            }
        }

        $successMessage = 'L\'observation/remarque a été mise à jour avec succès.';
        if ($createdRemarksCount > 0) {
            $successMessage .= " {$createdRemarksCount} remarque(s) opérationnelle(s) ajoutée(s).";
        }

        return redirect()
            ->route('navires.observations.show', $observation)
            ->with('success', $successMessage);
    }

    /**
     * Remove the specified observation from storage.
     */
    public function destroy($id): RedirectResponse
    {
        $observation = Observation::findOrFail($id);
        $observation->delete();

        return redirect()
            ->route('navires.observations.index')
            ->with('success', 'L\'observation/remarque a été supprimée avec succès.');
    }

    /**
     * Get observations for a specific navire (API endpoint for AJAX).
     */
    public function getByNavire(Request $request, Navire $navire)
    {
        $observations = $navire->observations()
            ->with('navire')
            ->orderBy('entry_date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        return response()->json($observations);
    }

    /**
     * Get observations for a specific date range (API endpoint for AJAX).
     */
    public function getByDateRange(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'navire_id' => 'nullable|exists:navires,id',
            'type' => ['nullable', Rule::in(['observation', 'remark'])]
        ]);

        $query = Observation::with('navire')
            ->whereBetween('entry_date', [$request->start_date, $request->end_date]);

        if ($request->filled('navire_id')) {
            $query->where('navire_id', $request->navire_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $observations = $query->orderBy('entry_date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        return response()->json($observations);
    }
}
