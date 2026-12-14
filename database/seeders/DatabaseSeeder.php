<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Executa os seeders da aplicação
    public function run(): void
    {
        // Criar os Distritos
        $this->call(DistritoSeeder::class);

        // Criar os Estabelecimentos
        $this->call(EstabelecimentoSeeder::class);
    }
}