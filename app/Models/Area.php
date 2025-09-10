<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['locacion_id', 'nombre'];

    public function locacion()
    {
        return $this->belongsTo(Locacion::class);
    }
}
