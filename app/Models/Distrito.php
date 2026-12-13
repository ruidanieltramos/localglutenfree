<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

// Define os campos que podem ser preenchidos em conjunto.
#[Fillable(['nome', 'slug'])]
class Distrito extends Model
{
    // Um distrito pode ter vários estabelecimentos associados.
    public function estabelecimentos(): HasMany
    {
        return $this->hasMany(Estabelecimento::class);
    }
}