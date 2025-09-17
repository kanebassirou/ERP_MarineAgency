<?php

namespace App\Http\Controllers;

use App\Models\DailyStatusReport;
use App\Models\DailyStatusDetail;
use App\Models\Navire;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DailyStatusController extends Controller
{
    /**
     * Display a listing of the daily status reports.
     */
    public function index(Request $request): View
    {
        $query = DailyStatusReport::with(['navire', 'details']);

        // Filter by navire if specified
        if ($request->filled('navire_id')) {
            $query->where('navire_id', $request->navire_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('report_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('report_date', '<=', $request->date_to);
        }

        // Free-text search
        if ($request->filled('q')) {
            $searchTerm = '%' . $request->q . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('navire', function ($navQuery) use ($searchTerm) {
                    $navQuery->where('nom', 'like', $searchTerm);
                });
            });
        }

        // Sorting
        $sortColumn = $request->get('sort', 'report_date');
        $sortDirection = 'desc';

        if (str_contains($sortColumn, ':')) {
            [$sortColumn, $sortDirection] = explode(':', $sortColumn);
        }

        $allowedSortColumns = ['report_date', 'total_discharged_weight', 'total_remaining_weight', 'created_at'];
        if (!in_array($sortColumn, $allowedSortColumns)) {
            $sortColumn = 'report_date';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query->orderBy($sortColumn, $sortDirection);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 15, 25, 50]) ? $perPage : 15;

        $reports = $query->paginate($perPage);
        $reports->appends($request->query());

        // Get navires for filter dropdown
        $navires = Navire::orderBy('nom')->get();

        // Pass current filters to view
        $filters = $request->only(['navire_id', 'date_from', 'date_to', 'q', 'sort', 'per_page']);

        return view('navires.daily-status.index', compact('reports', 'navires', 'filters'));
    }

    /**
     * Show the form for creating a new daily status report.
     */
    public function create(Request $request): View
    {
        $navires = Navire::orderBy('nom')->get();
        $selectedNavireId = $request->get('navire_id');
        $selectedNavire = null;
        
        if ($selectedNavireId && is_numeric($selectedNavireId)) {
            $selectedNavire = Navire::find($selectedNavireId);
        }

        // Get bag types for dropdowns
        $bagTypes = DailyStatusDetail::getBagTypes();
        
        // Get previous cumulative for the selected navire if any
        $previousCumulative = null;
        if ($selectedNavire) {
            $latestReport = DailyStatusReport::where('navire_id', $selectedNavire->id)
                ->orderBy('report_date', 'desc')
                ->first();
            
            if ($latestReport) {
                $previousCumulative = [
                    'sacks' => $latestReport->new_cumulative_sacks,
                    'weight' => $latestReport->new_cumulative_weight,
                ];
            }
        }
        
        return view('navires.daily-status.create', compact(
            'navires', 
            'selectedNavire', 
            'bagTypes', 
            'previousCumulative'
        ));
    }

    /**
     * Store a newly created daily status report in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Debug: Log the incoming request data
        Log::info('DailyStatus Store Request Data:', [
            'all_data' => $request->all(),
            'discharged' => $request->get('discharged'),
            'remaining' => $request->get('remaining')
        ]);

        try {
            // Validate main report data
            $validated = $request->validate([
                'navire_id' => ['required', 'integer', 'exists:navires,id'],
                'report_date' => ['required', 'date'],
                'previous_cumulative_sacks' => ['required', 'integer', 'min:0'],
                'previous_cumulative_weight' => ['required', 'numeric', 'min:0'],
                
                // Validate discharged details
                'discharged' => ['nullable', 'array'],
                'discharged.*.bag_type' => ['required_with:discharged.*', 'string', 'in:25,50,other'],
                'discharged.*.unit_weight' => ['required_with:discharged.*', 'numeric', 'min:0.001', 'max:1000'],
                'discharged.*.sacks_count' => ['required_with:discharged.*', 'integer', 'min:1'],
                
                // Validate remaining details
                'remaining' => ['nullable', 'array'],
                'remaining.*.bag_type' => ['required_with:remaining.*', 'string', 'in:25,50,other'],
                'remaining.*.unit_weight' => ['required_with:remaining.*', 'numeric', 'min:0.001', 'max:1000'],
                'remaining.*.sacks_count' => ['required_with:remaining.*', 'integer', 'min:1'],
            ]);
            
            Log::info('Validation passed:', $validated);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed:', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            throw $e;
        }

        // Check if report already exists for this navire and date
        $existingReport = DailyStatusReport::where('navire_id', $validated['navire_id'])
            ->where('report_date', $validated['report_date'])
            ->first();
            
        if ($existingReport) {
            return back()
                ->withInput()
                ->withErrors(['report_date' => 'Un rapport existe déjà pour ce navire à cette date.']);
        }

        DB::beginTransaction();
        
        try {
            // Calculate totals
            $dischargedTotals = $this->calculateTotals($request->get('discharged', []));
            $remainingTotals = $this->calculateTotals($request->get('remaining', []));
            
            // Calculate new cumulative
            $newCumulativeSacks = $validated['previous_cumulative_sacks'] + $dischargedTotals['sacks'];
            $newCumulativeWeight = $validated['previous_cumulative_weight'] + $dischargedTotals['weight'];

            // Create main report
            $reportData = [
                'navire_id' => $validated['navire_id'],
                'report_date' => $validated['report_date'],
                'previous_cumulative_sacks' => $validated['previous_cumulative_sacks'],
                'previous_cumulative_weight' => $validated['previous_cumulative_weight'],
                'total_discharged_sacks' => $dischargedTotals['sacks'],
                'total_discharged_weight' => $dischargedTotals['weight'],
                'total_remaining_sacks' => $remainingTotals['sacks'],
                'total_remaining_weight' => $remainingTotals['weight'],
                'new_cumulative_sacks' => $newCumulativeSacks,
                'new_cumulative_weight' => $newCumulativeWeight,
            ];
            
            Log::info('Creating main report:', $reportData);
            $report = DailyStatusReport::create($reportData);
            Log::info('Main report created with ID:', ['id' => $report->id]);

            // Create discharged details
            if ($request->has('discharged') && is_array($request->discharged)) {
                Log::info('Processing discharged details:', $request->discharged);
                foreach ($request->discharged as $index => $dischargedData) {
                    Log::info("Discharged item $index:", $dischargedData);
                    
                    // More robust validation
                    if (!isset($dischargedData['bag_type']) || 
                        !isset($dischargedData['unit_weight']) || 
                        !isset($dischargedData['sacks_count']) ||
                        empty(trim($dischargedData['bag_type'])) || 
                        empty(trim($dischargedData['sacks_count'])) ||
                        $dischargedData['sacks_count'] <= 0) {
                        Log::warning("Skipping discharged item $index - missing or invalid data");
                        continue;
                    }
                    
                    $unitWeight = (float) $dischargedData['unit_weight'];
                    $sacksCount = (int) $dischargedData['sacks_count'];
                    $totalWeight = ($sacksCount * $unitWeight) / 1000;
                    
                    $detailData = [
                        'daily_status_report_id' => $report->id,
                        'category' => 'discharged',
                        'bag_type' => trim($dischargedData['bag_type']),
                        'unit_weight' => $unitWeight,
                        'sacks_count' => $sacksCount,
                        'total_weight' => $totalWeight,
                    ];
                    
                    Log::info("Creating discharged detail:", $detailData);
                    $detail = DailyStatusDetail::create($detailData);
                    Log::info("Discharged detail created with ID:", ['id' => $detail->id]);
                }
            } else {
                Log::info('No discharged data received or invalid format');
            }

            // Create remaining details
            if ($request->has('remaining') && is_array($request->remaining)) {
                Log::info('Processing remaining details:', $request->remaining);
                foreach ($request->remaining as $index => $remainingData) {
                    Log::info("Remaining item $index:", $remainingData);
                    
                    // More robust validation
                    if (!isset($remainingData['bag_type']) || 
                        !isset($remainingData['unit_weight']) || 
                        !isset($remainingData['sacks_count']) ||
                        empty(trim($remainingData['bag_type'])) || 
                        empty(trim($remainingData['sacks_count'])) ||
                        $remainingData['sacks_count'] <= 0) {
                        Log::warning("Skipping remaining item $index - missing or invalid data");
                        continue;
                    }
                    
                    $unitWeight = (float) $remainingData['unit_weight'];
                    $sacksCount = (int) $remainingData['sacks_count'];
                    $totalWeight = ($sacksCount * $unitWeight) / 1000;
                    
                    $detailData = [
                        'daily_status_report_id' => $report->id,
                        'category' => 'remaining',
                        'bag_type' => trim($remainingData['bag_type']),
                        'unit_weight' => $unitWeight,
                        'sacks_count' => $sacksCount,
                        'total_weight' => $totalWeight,
                    ];
                    
                    Log::info("Creating remaining detail:", $detailData);
                    $detail = DailyStatusDetail::create($detailData);
                    Log::info("Remaining detail created with ID:", ['id' => $detail->id]);
                }
            } else {
                Log::info('No remaining data received or invalid format');
            }

            DB::commit();
            
            return redirect()
                ->route('navires.daily-status.show', $report)
                ->with('success', 'Rapport journalier créé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la création du rapport: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified daily status report.
     */
    public function show(DailyStatusReport $dailyStatusReport): View
    {
        $report = $dailyStatusReport->load(['navire', 'details', 'dischargedDetails', 'remainingDetails']);
        
        // Get previous and next reports for navigation
        $previousReport = $report->getPreviousReport();
        $nextReport = $report->getNextReport();
        
        return view('navires.daily-status.show', compact('report', 'previousReport', 'nextReport'));
    }

    /**
     * Show the form for editing the specified daily status report.
     */
    public function edit(DailyStatusReport $dailyStatusReport): View
    {
        $report = $dailyStatusReport->load(['navire', 'details', 'dischargedDetails', 'remainingDetails']);
        
        $navires = Navire::orderBy('nom')->get();
        $bagTypes = DailyStatusDetail::getBagTypes();
        
        // Organize details by category for easier form population
        $dischargedDetails = $report->dischargedDetails->toArray();
        $remainingDetails = $report->remainingDetails->toArray();
        
        return view('navires.daily-status.edit', compact(
            'report', 
            'navires', 
            'bagTypes', 
            'dischargedDetails', 
            'remainingDetails'
        ));
    }

    /**
     * Update the specified daily status report in storage.
     */
    public function update(Request $request, DailyStatusReport $dailyStatusReport): RedirectResponse
    {
        $report = $dailyStatusReport;
        
        Log::info('Update request received', [
            'report_id' => $report->id,
            'request_data' => $request->all()
        ]);
        
        // Validate updated data
        $validated = $request->validate([
            'navire_id' => ['required', 'integer', 'exists:navires,id'],
            'report_date' => ['required', 'date'],
            'previous_cumulative_sacks' => ['required', 'integer', 'min:0'],
            'previous_cumulative_weight' => ['required', 'numeric', 'min:0'],
            
            // Validate discharged details
            'discharged' => ['nullable', 'array'],
            'discharged.*.bag_type' => ['required_with:discharged.*', 'string', 'in:25,50,other'],
            'discharged.*.unit_weight' => ['required_with:discharged.*', 'numeric', 'min:0.001', 'max:1000'],
            'discharged.*.sacks_count' => ['required_with:discharged.*', 'integer', 'min:1'],
            
            // Validate remaining details
            'remaining' => ['nullable', 'array'],
            'remaining.*.bag_type' => ['required_with:remaining.*', 'string', 'in:25,50,other'],
            'remaining.*.unit_weight' => ['required_with:remaining.*', 'numeric', 'min:0.001', 'max:1000'],
            'remaining.*.sacks_count' => ['required_with:remaining.*', 'integer', 'min:1'],
        ]);

        // Check if another report exists for this navire and date (excluding current)
        $existingReport = DailyStatusReport::where('navire_id', $validated['navire_id'])
            ->where('report_date', $validated['report_date'])
            ->where('id', '!=', $report->id)
            ->first();
            
        if ($existingReport) {
            return back()
                ->withInput()
                ->withErrors(['report_date' => 'Un autre rapport existe déjà pour ce navire à cette date.']);
        }

        DB::beginTransaction();
        
        try {
            // Calculate new totals
            $dischargedTotals = $this->calculateTotals($request->get('discharged', []));
            $remainingTotals = $this->calculateTotals($request->get('remaining', []));
            
            // Calculate new cumulative
            $newCumulativeSacks = $validated['previous_cumulative_sacks'] + $dischargedTotals['sacks'];
            $newCumulativeWeight = $validated['previous_cumulative_weight'] + $dischargedTotals['weight'];

            // Update main report
            $report->update([
                'navire_id' => $validated['navire_id'],
                'report_date' => $validated['report_date'],
                'previous_cumulative_sacks' => $validated['previous_cumulative_sacks'],
                'previous_cumulative_weight' => $validated['previous_cumulative_weight'],
                'total_discharged_sacks' => $dischargedTotals['sacks'],
                'total_discharged_weight' => $dischargedTotals['weight'],
                'total_remaining_sacks' => $remainingTotals['sacks'],
                'total_remaining_weight' => $remainingTotals['weight'],
                'new_cumulative_sacks' => $newCumulativeSacks,
                'new_cumulative_weight' => $newCumulativeWeight,
            ]);

            // Delete existing details
            $report->details()->delete();

            // Create new discharged details
            if ($request->has('discharged')) {
                foreach ($request->discharged as $dischargedData) {
                    if (empty($dischargedData['bag_type']) || empty($dischargedData['sacks_count'])) {
                        continue;
                    }
                    
                    $totalWeight = ($dischargedData['sacks_count'] * $dischargedData['unit_weight']) / 1000;
                    
                    DailyStatusDetail::create([
                        'daily_status_report_id' => $report->id,
                        'category' => 'discharged',
                        'bag_type' => $dischargedData['bag_type'],
                        'unit_weight' => $dischargedData['unit_weight'],
                        'sacks_count' => $dischargedData['sacks_count'],
                        'total_weight' => $totalWeight,
                    ]);
                }
            }

            // Create new remaining details
            if ($request->has('remaining')) {
                foreach ($request->remaining as $remainingData) {
                    if (empty($remainingData['bag_type']) || empty($remainingData['sacks_count'])) {
                        continue;
                    }
                    
                    $totalWeight = ($remainingData['sacks_count'] * $remainingData['unit_weight']) / 1000;
                    
                    DailyStatusDetail::create([
                        'daily_status_report_id' => $report->id,
                        'category' => 'remaining',
                        'bag_type' => $remainingData['bag_type'],
                        'unit_weight' => $remainingData['unit_weight'],
                        'sacks_count' => $remainingData['sacks_count'],
                        'total_weight' => $remainingData['total_weight'] ?? $totalWeight,
                    ]);
                }
            }

            DB::commit();
            
            return redirect()
                ->route('navires.daily-status.show', $report)
                ->with('success', 'Rapport journalier mis à jour avec succès.');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la mise à jour du rapport: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified daily status report from storage.
     */
    public function destroy(DailyStatusReport $dailyStatusReport): RedirectResponse
    {
        $report = $dailyStatusReport;
        
        DB::beginTransaction();
        
        try {
            // Delete details first (cascade should handle this, but being explicit)
            $report->details()->delete();
            
            // Delete main report
            $report->delete();
            
            DB::commit();
            
            return redirect()
                ->route('navires.daily-status.index')
                ->with('success', 'Rapport journalier supprimé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()
                ->route('navires.daily-status.index')
                ->withErrors(['error' => 'Erreur lors de la suppression du rapport: ' . $e->getMessage()]);
        }
    }

    /**
     * Get daily status reports for a specific navire (API endpoint).
     */
    public function getByNavire(Request $request, Navire $navire)
    {
        $reports = $navire->dailyStatusReports()
            ->with(['details'])
            ->chronological()
            ->limit(50) // Limit to recent reports
            ->get();

        return response()->json($reports);
    }

    /**
     * Get daily status reports for a specific date range (API endpoint).
     */
    public function getByDateRange(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'navire_id' => 'nullable|exists:navires,id',
        ]);

        $query = DailyStatusReport::with(['navire', 'details'])
            ->dateRange($request->start_date, $request->end_date);

        if ($request->filled('navire_id')) {
            $query->forNavire($request->navire_id);
        }

        $reports = $query->chronological()->get();

        return response()->json($reports);
    }

    /**
     * Get summary statistics for dashboard.
     */
    public function getSummaryStats(Request $request)
    {
        $totalReports = DailyStatusReport::count();
        $activeShips = DailyStatusReport::distinct('navire_id')->count();
        
        $recentReports = DailyStatusReport::with(['navire'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get monthly trend data for the last 6 months
        $monthlyData = DailyStatusReport::selectRaw('
                DATE_FORMAT(report_date, "%Y-%m") as month,
                COUNT(*) as reports_count,
                SUM(total_discharged_weight) as total_discharged,
                AVG(total_remaining_weight) as avg_remaining
            ')
            ->where('report_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();
        
        return response()->json([
            'total_reports' => $totalReports,
            'active_ships' => $activeShips,
            'recent_reports' => $recentReports,
            'monthly_trend' => $monthlyData,
        ]);
    }

    /**
     * Calculate previous cumulative for a navire up to a specific date.
     */
    protected function calculatePreviousCumulative($navireId, $date)
    {
        $latestReport = DailyStatusReport::where('navire_id', $navireId)
            ->where('report_date', '<', $date)
            ->orderBy('report_date', 'desc')
            ->first();
        
        if ($latestReport) {
            return [
                'sacks' => $latestReport->new_cumulative_sacks,
                'weight' => $latestReport->new_cumulative_weight,
            ];
        }
        
        return [
            'sacks' => 0,
            'weight' => 0.000,
        ];
    }

    /**
     * Calculate totals from details array.
     */
    protected function calculateTotals(array $details): array
    {
        $totalSacks = 0;
        $totalWeight = 0.0;
        
        foreach ($details as $detail) {
            if (empty($detail['sacks_count']) || empty($detail['unit_weight'])) {
                continue;
            }
            
            $sacks = (int) $detail['sacks_count'];
            $unitWeight = (float) $detail['unit_weight'];
            $weight = ($sacks * $unitWeight) / 1000; // Convert to MT
            
            $totalSacks += $sacks;
            $totalWeight += $weight;
        }
        
        return [
            'sacks' => $totalSacks,
            'weight' => round($totalWeight, 3),
        ];
    }

    /**
     * Validate discharged details from request.
     */
    protected function validateDischargedDetails(Request $request): array
    {
        // TODO: Implement validation for discharged details
        // - Validate each row structure
        // - Check required fields
        // - Validate numeric values
        
        return [];
    }

    /**
     * Validate remaining details from request.
     */
    protected function validateRemainingDetails(Request $request): array
    {
        // TODO: Implement validation for remaining details
        // - Similar to discharged validation
        // - Additional business rule checks
        
        return [];
    }
}
