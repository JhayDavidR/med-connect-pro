<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuOption extends Model
{
    //  Tabla Correcta
    protected $table = 'menu_options'; 
    
    // La llave primaria es 'id' por defecto en Laravel, no hace falta especificarla si es 'id'
    // protected $primaryKey = 'id'; 

    protected $fillable = [
        'parent_id', 
        'title', 
        'slug', 
        'route', 
        'icon', 
        'type', 
        'order_index', 
        'is_active'
    ];

    // Relación recursiva (Un menú tiene hijos que apuntan a su ID como parent_id)
    public function children()
    {
        return $this->hasMany(MenuOption::class, 'parent_id', 'id')->orderBy('order_index');
    }
}