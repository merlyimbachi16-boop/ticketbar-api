<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reserva';

    protected $primaryKey = 'id_reserva';

    protected $fillable = [
        'id_cliente',
        'id_mesa',
        'fecha',
    ];
}