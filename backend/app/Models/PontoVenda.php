<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PontoVenda extends Model
{
    protected $table = 'pontos_venda';

    protected $fillable = [
        'nome',
        'categoria',
        'bairro',
        'contacto',
        'latitude',
        'longitude',
        'origem',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public const CATEGORIAS = ['mercearia', 'banca', 'ambulante', 'outro'];

    public const ORIGENS = ['manual', 'csv'];
}
