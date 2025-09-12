<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Componente extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'codigo', 'descripcion'];

    public function activos()
    {
        return $this->belongsToMany(Activo::class)->withTimestamps();
    }
}
