<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'etage'
    ];

    /**
     * Relation : un service peut avoir plusieurs agents
     */
    public function agents()
    {
        return $this->hasMany(Agent::class);
    }
}
