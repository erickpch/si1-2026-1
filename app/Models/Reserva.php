<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = ['costo', 'fecha', 'user_id', 'habitacion_id'];
}
