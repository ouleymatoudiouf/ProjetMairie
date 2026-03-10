<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    // Les dates à caster automatiquement
    protected $casts = [
        'date_naissance' => 'date',
        'date_embauche' => 'date',
    ];

    // Champs autorisés à l'insertion ou mise à jour
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'date_naissance',
        'lieu_naissance',
        'date_embauche',
        'telephone',
        'email',
        'fonction_id',   // clé étrangère vers la table fonctions
        'statut',
        'direction_id',  // clé étrangère vers directions
        'service_id',    // clé étrangère vers services
    ];

    /**
     * Relation vers Direction
     */
    public function direction()
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    /**
     * Relation vers Service
     */
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * Relation vers Fonction
     */
    public function fonction()
    {
        return $this->belongsTo(Fonction::class, 'fonction_id');
    }
}
