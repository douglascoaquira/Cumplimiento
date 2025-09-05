<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CumplimientoTareaEjecutivo2 extends Model
{
    //
    protected $table = 'INTL.CumplimientoTareaEjecutivo_2';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'RealizadoPor',
        'Fecha',
        'TipoArea',
        'Comentario',
    ];
}
