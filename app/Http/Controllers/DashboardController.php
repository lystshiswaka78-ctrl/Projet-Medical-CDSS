<?php

namespace App\Http\Controllers;

use App\Models\MedicalCase;
use App\Models\ReceptionSheet;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $nombreCas = MedicalCase::where('user_id', Auth::id())->count();
        $derniersCas = MedicalCase::where('user_id', Auth::id())->latest()->take(3)->get();
        
        // On récupère uniquement les fiches d'admission de la réception
        $receptions = ReceptionSheet::latest()->get();

        return view('dashboard', compact('nombreCas', 'derniersCas', 'receptions'));
    }
}