<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $fillable = ['fecha', 'numero_receta', 'medico_id', 'paciente_id'];

    protected $casts = ['fecha' => 'date'];

    public function medico()
    {
        return $this->belongsTO(Medico::class);
    }

    public function paciente()
    {
        return $this->belongsTO(Paciente::class);
    }

    public function detalles()
    {
        return $this->hasmany(DetalleReceta::class);
    }

}
