<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Establecimiento extends Model
{
    protected $fillable = ['nombre', 'direccion'];

public function medicos(){
    return $this->hasMany(Medico::class);
}

}


