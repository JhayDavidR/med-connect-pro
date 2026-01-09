<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuOption extends Model
{
    protected $table = 'menu_options'; 
    
    // La llave primaria es 'id' por defecto en Laravel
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
    // Relación para obtener los hijos (sub-menús)
    public function children()
    {
        return $this->hasMany(MenuOption::class, 'parent_id')
                    ->orderBy('order_index', 'asc');
    }

    // Relación para obtener el padre
    public function parent()
    {
        return $this->belongsTo(MenuOption::class, 'parent_id');
    }
}