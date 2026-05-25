<?php

namespace App\Http\Controllers;

use App\Models\ChatbotMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    /**
     * Afficher l'interface du chatbot avec l'historique de l'utilisateur.
     */
    public function index()
    {
        $historique = ChatbotMessage::where('user_id', Auth::id())
            ->latest()
            ->take(20)
            ->get()
            ->reverse();

        return view('chatbot.index', compact('historique'));
    }

    /**
     * Traiter et envoyer le message du médecin à l'API Google Gemini.
     */
   public function envoyer(Request $request)
{
    $request->validate([
        'message' => 'required|string',
    ]);

    $messagePraticien = $request->message;
    $apiKey = env('GEMINI_API_KEY');

    $promptSysteme = "Tu es un assistant virtuel expert en Système d'Aide à la Décision Médicale (CDSS). "
                   . "Ton rôle est d'aider le médecin connecté en analysant les symptômes fournis, "
                   . "en suggérant des pistes de diagnostics différentiels ou des protocoles thérapeutiques de première ligne, "
                   . "tout en restant professionnel, concis et factuel. "
                   . "Rappelle subtilement si nécessaire que tes conseils sont des suggestions d'aide et que le médecin reste le seul décideur.\n\n"
                   . "Message du médecin : " . $messagePraticien;

    try {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $promptSysteme]
                    ]
                ]
            ]
        ]);

        if ($response->successful()) {
            $resultat = $response->json();
            $reponseAssistant = $resultat['candidates'][0]['content']['parts'][0]['text'] ?? "Désolé, je n'ai pas pu formuler de recommandation.";
        } 
        // GESTION DU CAS 503 (Surcharge Google)
        elseif ($response->status() == 503) {
            $reponseAssistant = "⚠️ [Mode Secours CDSS] : Le serveur d'analyse IA principal est actuellement saturé. Pour votre sécurité et celle du patient, veuillez vous référer temporairement aux guides cliniques standard de l'établissement ou réitérer votre demande dans quelques secondes.";
        } 
        else {
            $errorResponse = $response->json();
            $erreurDetail = $errorResponse['error']['message'] ?? 'Erreur de configuration.';
            $reponseAssistant = "Erreur de communication (Code " . $response->status() . ") : " . $erreurDetail;
        }

    } catch (\Exception $e) {
        $reponseAssistant = "Le service d'assistance virtuelle est momentanément indisponible : " . $e->getMessage();
    }

    // Enregistrement propre dans votre table SQLite
    ChatbotMessage::create([
        'user_id' => Auth::id(),
        'message_medecin' => $messagePraticien,
        'reponse_assistant' => $reponseAssistant,
    ]);

    return redirect()->route('chatbot.index');
}
}