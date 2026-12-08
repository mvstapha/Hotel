<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Equipement extends Model
{
    protected $table = 'equipements';

    protected $fillable = [
        'name',
        'description'
    ];

    public function chambres(): BelongsToMany
    {
        return $this->belongsToMany(
            Chambre::class,
            'equipement_chambre',
            'equipment_id',
            'room_id'
        );
    }
}
