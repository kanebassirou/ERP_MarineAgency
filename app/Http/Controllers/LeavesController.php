<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use Illuminate\Http\Request;

class LeavesController extends Controller
{
    public function index(){
        $leaves = Leave::orderBy('id', 'desc')->where('employee_id', auth()->user()->id)->get();
        return view('request.leaves.index', compact('leaves'));
    }

    public function create(){
        return view('request.leaves.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin'   => 'required|date|after_or_equal:date_debut',
            'motif'      => 'nullable|string|max:500',
        ]);

        Leave::create([
            'employee_id' => auth()->id(),
            'date_debut'  => $request->date_debut,
            'date_fin'    => $request->date_fin,
            'motif'       => $request->motif,
            'statut'      => 'en_attente',
        ]);

        return redirect()->route('leave.index')->with('success', 'Votre demande de congé a été soumise avec succès.');
    }

    public function edit($id)
    {
        $leaveRequest = Leave::findOrFail($id);

        if ($leaveRequest->employee_id !== auth()->id()) {
            return redirect()->route('leave.index')->with('error', 'Accès non autorisé.');
        }

        return view('request.leaves.edit', compact('leaveRequest'));
    }

    public function update(Request $request, $id)
    {
        $leaveRequest = Leave::findOrFail($id);

        if ($leaveRequest->employee_id !== auth()->id()) {
            return redirect()->route('leave.index')->with('error', 'Accès non autorisé.');
        }

        $request->validate([
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin'   => 'required|date|after_or_equal:date_debut',
            'motif'      => 'nullable|string|max:500',
        ]);

        $leaveRequest->update([
            'date_debut' => $request->date_debut,
            'date_fin'   => $request->date_fin,
            'motif'      => $request->motif,
        ]);

        return redirect()->route('leave.index')->with('success', 'Demande de congé mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $leaveRequest = Leave::findOrFail($id);

        if ($leaveRequest->employee_id !== auth()->id()) {
            return redirect()->route('leave.index')->with('error', 'Accès non autorisé.');
        }

        $leaveRequest->delete();

        return redirect()->route('leave.index')->with('success', 'Demande de congé supprimée avec succès.');
    }

    public function indexAdmin(){
        $leaves = Leave::with('employee')->orderBy('id', 'desc')->get();
        return view('rh-paie.leave-request.index', compact('leaves'));
    }

    public function confirmAdmin($id)
    {
        $advance = Leave::findOrFail($id);
        $advance->statut = 'approuve';
        $advance->save();

        return redirect()->back()->with('success', 'Demande confirmée avec succès.');
    }


    public function rejectAdmin($id){
        $advance = Leave::findOrFail($id);
        $advance->statut = 'refuse';
        $advance->save();

        return redirect()->back()->with('success', 'Demande rejectée avec succès.');
    }



}
