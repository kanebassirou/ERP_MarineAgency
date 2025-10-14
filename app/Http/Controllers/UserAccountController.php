<?php
namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserAccountController extends Controller
{
    // Affiche la page Mon Compte avec association utilisateur -> employé
    public function index()
    {
        $user = Auth::user();
        $employees = Employee::where('actif', true)
            ->orderBy('prenom')
            ->orderBy('nom')
            ->get();

        $linkedEmployee = null;
        $linkedEmployeeId = null;

        if (isset($user->employe_id) && $user->employe_id) {
            $linkedEmployeeId = $user->employe_id;
            $linkedEmployee = Employee::find($linkedEmployeeId);
        } else {
            $employeeWithSameEmail = Employee::where('email', $user->email)->first();
            if ($employeeWithSameEmail) {
                $linkedEmployee = $employeeWithSameEmail;
                $linkedEmployeeId = $employeeWithSameEmail->id;
            }
        }

        return view('user.account', compact('user', 'employees', 'linkedEmployee', 'linkedEmployeeId'));
    }

    // Associer un employé à l'utilisateur connecté
    public function linkEmployee(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ], [
            'employee_id.required' => 'Veuillez sélectionner un employé',
            'employee_id.exists' => "L'employé sélectionné n'existe pas",
        ]);

        $user = Auth::user();

        try {
            if (DB::connection()->getSchemaBuilder()->hasColumn('users', 'employe_id')) {
                DB::table('users')->where('id', $user->id)->update(['employe_id' => $request->input('employee_id')]);

                return redirect()->route('user.account')
                    ->with('success', "Votre compte a été associé à l'employé sélectionné avec succès.");
            }

            return redirect()->route('user.account')
                ->with('error', "Impossible de lier votre compte à un employé. La fonctionnalité n'est pas configurée correctement. Contactez l'administrateur.");
        } catch (\Exception $e) {
            return redirect()->route('user.account')
                ->with('error', "Une erreur est survenue lors de l'association de votre compte: " . $e->getMessage());
        }
    }

    // Dissocier l'employé de l'utilisateur connecté
    public function unlinkEmployee()
    {
        $user = Auth::user();

        if (DB::connection()->getSchemaBuilder()->hasColumn('users', 'employe_id')) {
            DB::table('users')->where('id', $user->id)->update(['employe_id' => null]);

            return redirect()->route('user.account')
                ->with('success', "Votre compte a été dissocié de l'employé avec succès.");
        }

        return redirect()->route('user.account')
            ->with('error', "Impossible de dissocier votre compte. La fonctionnalité n'est pas configurée correctement.");
    }
}
