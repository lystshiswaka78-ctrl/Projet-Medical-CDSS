<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class MedicalCase extends Model
{
    use HasFactory;

    // Définition du nom exact de la table
    protected $table = 'medical_cases';

    // Autorisation d'écriture de masse pour ces colonnes
    protected $fillable = [
        'diagnostic',
        'tranche_age',
        'symptomes',
        'nom_molecule',
        'posologie',
        'efficacite',
        'user_id',
    ];

    // Relation avec l'utilisateur/médecin (optionnel mais recommandé)
    public function user()
    {
        return $table->belongsTo(User::class);
    }
}