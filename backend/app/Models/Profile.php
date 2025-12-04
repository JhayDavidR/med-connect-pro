<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // protected $table = 'tbl_profiles';

    protected $fillable = [
        'name',
        'description',
        'is_active'
    ];

    // Relación inversa (opcional): Un perfil tiene muchos usuarios
    public function users()
    {
        return $this->hasMany(User::class, 'profile_id');
    }
}