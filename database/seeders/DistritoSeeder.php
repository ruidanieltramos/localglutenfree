<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distrito;

class DistritoSeeder extends Seeder
{
    public function run(): void
    {
        // Regista os três distritos disponíveis na aplicação.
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