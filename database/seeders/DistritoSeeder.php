<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distrito;

class DistritoSeeder extends Seeder
{
    public function run(): void
    {
        // Cria os três distritos (nome/slug)
        Distrito::create([
            'nome' => 'Porto',
            'slug' => 'porto',
        ]);

        Distrito::create([
            'nome' => 'Lisboa',
            'slug' => 'lisboa',
        ]);

        Distrito::create([
            'nome' => 'Aveiro',
            'slug' => 'aveiro',
        ]);
    }
}