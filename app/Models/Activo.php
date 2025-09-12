<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Activo extends Model
{
    use HasFactory;

    protected $fillable = [
        'area_id',
        'nombre',
        'tag',
        'caf',
        'serie',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function componentes()
    {
        return $this->belongsToMany(Componente::class)->withTimestamps();
    }
}
