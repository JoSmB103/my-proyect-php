<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $fillable = ['nombre', 'establecimiento_id'];

    public function establecimiento(){
        return $this->belongsTo(Establecimiento::class);
    }

    public function recetas()
    {
        return $this->hasmany(Receta::class);
    }
}
