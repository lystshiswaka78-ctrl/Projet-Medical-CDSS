<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotMessage extends Model
{
    use HasFactory;

    // Assure-toi que le nom correspond bien à ta table SQLite
    protected $table = 'chatbot_messages'; 

    protected $fillable = [
        'user_id',
        'message_medecin',
        'reponse_assistant',
    ];

    /**
     * RELATION CRUCIALE : Relie le message à l'utilisateur (Médecin)
     * C'est cette fonction précise que l'AdminController recherche !
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}