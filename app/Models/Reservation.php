<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    #to ensure laravel will use the db bcs it only guesses db name from class name
    protected $table = 'reservations';

    protected $fillable = [
        'user_id',
        'room_id',
        'check_in',
        'check_out',
        'number_of_guests',
        'total_price',
        'status'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'decimal:2'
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
