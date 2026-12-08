<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeChambre extends Model
{
    protected $table = 'type_chambres';

    protected $fillable = [
        'name',
        'description',
        'max_capacity',
        'base_price'
    ];

    public function chambres(): HasMany
    {
        return $this->hasMany(Chambre::class, 'room_type_id');
    }
}
