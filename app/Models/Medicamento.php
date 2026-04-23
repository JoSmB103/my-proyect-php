<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    protected $fillable = ['nombre'];

    public function detalles()
    {
        return $this->hasmany(DetalleReceta::class);
    }
}
