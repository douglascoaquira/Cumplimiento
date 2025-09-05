<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CumplimientoTareaEjecutivo3 extends Model
{
    //
    protected $table = 'INTL.CumplimientoTareaEjecutivo_3';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'RealizadoPor',
        'Fecha',
        'Asunto',
        'Comentario',
    ];
}

