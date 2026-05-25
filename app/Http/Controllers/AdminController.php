<?php

namespace App\Http\Controllers;

use App\Models\ChatbotMessage;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Afficher le panneau de supervision de l'assistant virtuel (CDSS).
     */
    public function index()
{
    // Nombre total de messages envoyés à Gemini
    $totalMessages = ChatbotMessage::count();
    
    // Nombre total d'utilisateurs (médecins) inscrits
    $totalMedecins = User::count();
    
    // CORRECTION : On utilise paginate() au lieu de get() pour activer les liens de page
    $audits = ChatbotMessage::with('user')->latest()->paginate(15);

    // Envoie les données à la vue
    return view('admin.index', compact('totalMessages', 'totalMedecins', 'audits'));
}
}