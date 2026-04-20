<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $fillable = ['nombre'];

    public function toShow()
    {
        return [
            'id'         => $this->id,
            'nombre'     => $this->nombre,
            'creado_en'  => $this->created_at ? $this->created_at->format('d-m-Y H:i') : null,
        ];
    }
   
}
