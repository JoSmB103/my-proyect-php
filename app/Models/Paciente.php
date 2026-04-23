<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = ['nombre', 'edad'];

    public function recetas()
    {
        return $this->hasmany(Receta::class);
    }
}
