<?php

namespace App\Http\Controllers;

use App\Models\ReceptionSheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReceptionController extends Controller
{
    // Afficher le formulaire de réception
    public function create()
    {
        return view('reception.create');
    }

    // Enregistrer la fiche médicale
    public function store(Request $request)
    {
        $request->validate([
            'nom_patient' => 'required|string|max:255',
            'prenom_patient' => 'required|string|max:255',
            'genre' => 'required|string',
            'age' => 'required|integer|min:0',
            'temperature' => 'nullable|numeric',
            'tension_arterielle' => 'nullable|string',
            'poids' => 'nullable|integer',
            'motif_consultation' => 'required|string',
        ]);

        // On crée la fiche en y associant l'utilisateur connecté
        ReceptionSheet::create([
            'nom_patient' => $request->nom_patient,
            'prenom_patient' => $request->prenom_patient,
            'genre' => $request->genre,
            'age' => $request->age,
            'temperature' => $request->temperature,
            'tension_arterielle' => $request->tension_arterielle,
            'poids' => $request->poids,
            'motif_consultation' => $request->motif_consultation,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Fiche de réception enregistrée avec succès !');
    }
}