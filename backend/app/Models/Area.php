<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    // protected $table = 'tbl_areas'; 

    protected $fillable = [
        'name',
        'description', // Agrega otros campos si tu tabla los tiene
        'is_active'
    ];

    // Relación inversa (opcional): Un área tiene muchos usuarios
    public function users()
    {
        return $this->hasMany(User::class, 'area_id');
    }
}