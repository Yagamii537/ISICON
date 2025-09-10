<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Locacion extends Model
{
    // 👇 fuerza el nombre real de la tabla
    protected $table = 'locaciones';

    protected $fillable = ['campo_id', 'nombre'];

    public function campo()
    {
        return $this->belongsTo(Campo::class);
    }
    public function areas()
    {
        return $this->hasMany(Area::class);
    }
}
