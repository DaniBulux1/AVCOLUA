<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Referencia extends Model
{
    use HasFactory;

    protected $table = 'referencias';

    protected $fillable = [
        'asociado_id',
        'tipo',
        'nombre',
        'telefono',
        'fue_localizado',
        'conoce_asociado',
        'lo_recomienda',
        'parentesco',
        'observaciones',
    ];
}
