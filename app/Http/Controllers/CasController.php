<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MedicalCase;
use Illuminate\Support\Facades\Auth;

class CasController extends Controller
{
    public function enregistrer(Request $request)
    {
        // 1. Validation des données du formulaire
        $request->validate([
            'diagnostic' => 'required|string',
            'tranche_age' => 'required|string',
            'symptomes' => 'required|string',
            'nom_molecule' => 'nullable|string',
            'posologie' => 'nullable|string',
            'efficacite' => 'nullable|string',
        ]);

        // 2. Insertion en base de données
        MedicalCase::create([
            'diagnostic' => $request->diagnostic,
            'tranche_age' => $request->tranche_age,
            'symptomes' => $request->symptomes,
            'nom_molecule' => $request->nom_molecule,
            'posologie' => $request->posologie,
            'efficacite' => $request->efficacite,
            'user_id' => Auth::id() ?? 1, // Prend l'ID de l'utilisateur connecté, sinon met 1 par défaut
        ]);

        // 3. Redirection avec message de succès
        return redirect('/dashboard')->with('success', 'Le cas médical a bien été enregistré !');
    }
}