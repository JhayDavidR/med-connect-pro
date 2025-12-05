<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'email',
        'password',
        'address',      
        'phone',    
        'login_user', 
        'document_type_id',
        'document_number',
        'area_id',
        'profile_id',
        'status_id',
    ];

    /**
     * Atributos ocultos (no se envían en la API).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean', // Para que Angular lo reciba como true/false, no 1/0
    ];


    public function area()
    {
        // Asumiendo que tienes un modelo Area y la FK es area_id
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function profile()
    {
        // Asumiendo que tienes un modelo Profile y la FK es profile_id
        return $this->belongsTo(Profile::class, 'profile_id');
    }
}
