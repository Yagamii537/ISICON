<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrdenTrabajo extends Model
{
    use HasFactory;

    protected $table = 'ordenes_trabajo';

    protected $fillable = [
        'codigo',
        'area_id',
        'titulo',
        'descripcion',
        'solicitante',
        'prioridad',
        'estado',
        'fecha_solicitud',
        'fecha_programada',
        'fecha_cierre'
    ];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
    public function items()
    {
        return $this->hasMany(OrdenItem::class, 'orden_id');
    }

    // Helpers para contadores rápidos
    public function getActivosCountAttribute()
    {
        return $this->items()->whereNotNull('activo_id')->distinct('activo_id')->count('activo_id');
    }
    public function getComponentesCountAttribute()
    {
        return $this->items()->whereNotNull('componente_id')->distinct('componente_id')->count('componente_id');
    }
}
