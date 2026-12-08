<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avis extends Model
{
    protected $table = 'avis';

    protected $fillable = [
        'user_id',
        'room_id',
        'rating',
        'comment'
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'user_id');
    }

    public function chambre(): BelongsTo
    {
        return $this->belongsTo(Chambre::class, 'room_id');
    }
}
