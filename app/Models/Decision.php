<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decision extends Model
{
    protected $fillable = [
        'numero_decision',
        'type_decision',
        'date_decision',
        'date_effet',
        'agent_id',
        'fichier_pdf'
    ];

    // Une décision appartient à un agent
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
