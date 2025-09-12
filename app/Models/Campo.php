<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campo extends Model
{
    protected $fillable = ['nombre', 'bl'];

    public function locaciones()
    {
        return $this->hasMany(Locacion::class);
    }
}
