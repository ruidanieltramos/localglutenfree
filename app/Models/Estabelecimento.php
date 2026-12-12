<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Define os campos que podem ser preenchidos em conjunto.
class Estabelecimento extends Model
{
    protected $fillable = [
        'distrito_id',
        'nome',
        'cidade',
        'tipo_comida',
        'intervalo_preco',
        'preco_medio',
        'morada',
        'codigo_postal',
        'telefone',
        'data_registo',
        'descricao',
    ];

    // Cada estabelecimento pertence a um único distrito.
    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Distrito::class);
    }
}