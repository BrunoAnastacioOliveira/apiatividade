<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    protected $table = 'estoque';

    protected $fillable = [
        'nomeprod',
        'marcaprod',
        'descprod',
        'qtdprod',
        'dtentrada',
        'dtsaida',
    ];
}
