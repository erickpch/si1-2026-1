<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservaServicio extends Model
{
    protected $fillable = ['cantidad', 'reserva_id', 'servicio_id'];
}
