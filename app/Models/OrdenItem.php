<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrdenItem extends Model
{
    use HasFactory;

    protected $fillable = ['orden_id', 'activo_id', 'componente_id', 'notas'];

    public function orden()
    {
        return $this->belongsTo(OrdenTrabajo::class, 'orden_id');
    }
    public function activo()
    {
        return $this->belongsTo(Activo::class);
    }
    public function componente()
    {
        return $this->belongsTo(Componente::class);
    }
}
