<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Definimos la llave primaria personalizada.
     */
    protected $primaryKey = 'id_user';

    /**
     * Campos que se pueden llenar masivamente.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'id_role',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}