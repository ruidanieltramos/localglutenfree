<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Executa os seeders da aplicação.
     */
    public function run(): void
    {
        // Primeiro, regista os distritos.
        $this->call(DistritoSeeder::class);

        // Depois, regista os estabelecimentos associados aos distritos.
        $this->call(EstabelecimentoSeeder::class);
    }
}