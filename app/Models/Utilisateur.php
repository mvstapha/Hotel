<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens;
    protected $table = 'utilisateurs';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role_id'
    ];

    #Hide these info in JSON return 
    protected $hidden = [ 
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relations

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'user_id');
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class, 'user_id');
    }
}
