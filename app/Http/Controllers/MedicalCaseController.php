<?php

namespace App\Http\Controllers;

use App\Models\MedicalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalCaseController extends Controller
{
    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('medical_cases.create');
    }

    /**
     * Enregistre le cas et le traitement en base de données
     */
    public function store(Request $request)
    {
        // 1. Validation stricte (pour éviter les erreurs SQL de champs vides)
        $validated = $request->validate([
            'diagnostic'   => 'required|string|max:255',
            'tranche_age'  => 'required|string',
            'symptomes'    => 'nullable|string',
            'nom_molecule' => 'required|string|max:255',
            'posologie'    => 'nullable|string|max:255',
            'efficacite'   => 'required|integer|min:1|max:5',
        ]);

        // 2. On attache l'ID du médecin connecté
        $validated['user_id'] = Auth::id();

        // 3. On crée l'enregistrement unique (Cas + Traitement mélangés pour simplifier votre structure)
        MedicalCase::create($validated);

        // 4. Redirection vers le tableau de bord avec un message de succès
        return redirect()->route('dashboard')->with('success', 'Le cas clinique a été partagé avec succès.');
    }

    /**
     * Recherche les traitements par diagnostic
     */
    public function rechercher(Request $request)
    {
        $query = $request->input('diagnostic');

        // On simplifie la requête car le traitement est directement dans la table medical_cases
        $resultats = MedicalCase::where('diagnostic', 'LIKE', "%{$query}%")
            ->orderBy('efficacite', 'desc')
            ->get();

        return view('recherche_resultats', compact('resultats'));
    }
}