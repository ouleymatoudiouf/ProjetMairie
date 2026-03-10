<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Direction extends Model
{
    protected $fillable = [
        'nom_direction',
        'description'
    ];

    // Une direction a plusieurs agents
    public function agents()
    {
        return $this->hasMany(Agent::class);
    }
}
