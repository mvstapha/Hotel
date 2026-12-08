<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chambre extends Model
{
    protected $table = 'chambres';

    protected $fillable = [
        'room_type_id',
        'room_number',
        'floor',
        'description',
        'price_per_night',
        'status'
    ];

    public function typeChambre(): BelongsTo
    {
        return $this->belongsTo(TypeChambre::class, 'room_type_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'room_id');
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class, 'room_id');
    }

    public function equipements(): BelongsToMany
    {
        return $this->belongsToMany(
            Equipement::class,
            'equipement_chambre',
            'room_id',
            'equipment_id'
        );
    }
}
