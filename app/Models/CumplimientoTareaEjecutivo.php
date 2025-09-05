<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CumplimientoTareaEjecutivo extends Model
{
    //Importante: incluir el esquema para SQL server
    protected $table = 'INTL.CumplimientoTareaEjecutivo_1';
    protected $primaryKey = 'Id';
    public $incrementing = true;
    public $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'RealizadoPor',
        'Fecha',
        'Completado',
        'Comentario',
    ];

    protected $casts = [
        'Completado' => 'boolean',
        'Fecha' => 'date',
    ];
}
