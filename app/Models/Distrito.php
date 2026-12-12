<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Define os campos que podem ser preenchidos em conjunto.
class Distrito extends Model
{
    protected $fillable = [
        'nome',
        'slug',
    ];

    // Um distrito pode ter vários estabelecimentos associados.
    public function estabelecimentos(): HasMany
    {
        return $this->hasMany(Estabelecimento::class);
    }
}