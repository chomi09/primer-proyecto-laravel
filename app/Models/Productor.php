<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productor extends Model
{
    use HasFactory;

    protected $table = 'productores';

    protected $fillable = [
        'comite',
        'sector_comunidad',
        'genero',
        'dni',
        'ubigeo',
        'telefono',
        'nombres_completos',
        'codigo',
        'n_padron',
        'direccion',
        'fecha_nacimiento',
        'nivel_academico',
        'fecha_ingreso_cert',
        'fecha_ingreso_emp',
        'ruc',
        'status',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_ingreso_cert' => 'date',
        'fecha_ingreso_emp' => 'date',
    ];
}
