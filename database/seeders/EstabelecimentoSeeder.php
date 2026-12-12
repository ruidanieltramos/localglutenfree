<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distrito;

class EstabelecimentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Procura os três distritos através dos respetivos slugs.
        $porto = Distrito::where('slug', 'porto')->firstOrFail();
        $lisboa = Distrito::where('slug', 'lisboa')->firstOrFail();
        $aveiro = Distrito::where('slug', 'aveiro')->firstOrFail();

        // --------------------------------------------------
        // ESTABELECIMENTOS DO DISTRITO DO PORTO
        // --------------------------------------------------

        // 1. Pizzeria Italiana Con Essenza
        $porto->estabelecimentos()->create([
            'nome' => 'Pizzeria Italiana Con Essenza',
            'cidade' => 'Maia',
            'tipo_comida' => 'Italiano',
            'intervalo_preco' => '15-20€',
            'preco_medio' => 17.50,
            'morada' => 'R. Eng. Duarte Pacheco 277',
            'codigo_postal' => '4470-174',
            'telefone' => '+351 938 343 606',
            'data_registo' => '2026-12-01',
            'descricao' => 'Pizzaria italiana localizada na Maia, com oferta de pizzas tradicionais.',
        ]);

        // 2. Ristorante Italiano Con Essenza
        $porto->estabelecimentos()->create([
            'nome' => 'Ristorante Italiano Con Essenza',
            'cidade' => 'Matosinhos',
            'tipo_comida' => 'Italiano',
            'intervalo_preco' => '15-20€',
            'preco_medio' => 17.50,
            'morada' => 'Av. Menéres 400',
            'codigo_postal' => '4450-189',
            'telefone' => '+351 934 024 070',
            'data_registo' => '2026-12-01',
            'descricao' => 'Restaurante italiano localizado em Matosinhos.',
        ]);

        // 3. Padaria Celícias
        $porto->estabelecimentos()->create([
            'nome' => 'Padaria Celícias',
            'cidade' => 'Gaia',
            'tipo_comida' => 'Pastelaria',
            'intervalo_preco' => '5-10€',
            'preco_medio' => 7.50,
            'morada' => 'R. Machado dos Santos 639',
            'codigo_postal' => '4400-209',
            'telefone' => '+351 935 464 130',
            'data_registo' => '2026-12-01',
            'descricao' => 'Padaria e pastelaria localizada em Vila Nova de Gaia.',
        ]);

        // 4. Sergio Crivelli
        $porto->estabelecimentos()->create([
            'nome' => 'Sergio Crivelli',
            'cidade' => 'Matosinhos',
            'tipo_comida' => 'Italiano',
            'intervalo_preco' => '20-35€',
            'preco_medio' => 27.50,
            'morada' => 'Rua de Brito Capelo 705',
            'codigo_postal' => '4450-076',
            'telefone' => '+351 911 119 226',
            'data_registo' => '2026-12-01',
            'descricao' => 'Restaurante italiano localizado em Matosinhos.',
        ]);

        // 5. Com Cuore
        $porto->estabelecimentos()->create([
            'nome' => 'Com Cuore',
            'cidade' => 'Porto',
            'tipo_comida' => 'Café',
            'intervalo_preco' => '5-15€',
            'preco_medio' => 10.00,
            'morada' => 'Rua Trindade Coelho, Entrada 10, Loja 11',
            'codigo_postal' => '4050-618',
            'telefone' => '+351 938 435 560',
            'data_registo' => '2026-12-01',
            'descricao' => 'Café localizado no centro da cidade do Porto.',
        ]);

        // --------------------------------------------------
        // ESTABELECIMENTOS DO DISTRITO DE LISBOA
        // --------------------------------------------------

        // 6. Trattoria
        $lisboa->estabelecimentos()->create([
            'nome' => 'Trattoria',
            'cidade' => 'Lisboa',
            'tipo_comida' => 'Italiano',
            'intervalo_preco' => '15-35€',
            'preco_medio' => 25.00,
            'morada' => 'Rua Artilharia 1 79',
            'codigo_postal' => '1250-038',
            'telefone' => '+351 213 853 043',
            'data_registo' => '2026-12-01',
            'descricao' => 'Restaurante italiano localizado em Lisboa.',
        ]);

        // 7. Rice Me Deli
        $lisboa->estabelecimentos()->create([
            'nome' => 'Rice Me Deli',
            'cidade' => 'Lisboa',
            'tipo_comida' => 'Confeitaria',
            'intervalo_preco' => '5-50€',
            'preco_medio' => 27.50,
            'morada' => 'Avenida António Augusto Aguiar 124',
            'codigo_postal' => '1050-046',
            'telefone' => '+351 914 770 741',
            'data_registo' => '2026-12-01',
            'descricao' => 'Confeitaria localizada em Lisboa.',
        ]);

        // 8. Bali do Cais
        $lisboa->estabelecimentos()->create([
            'nome' => 'Bali do Cais',
            'cidade' => 'Lisboa',
            'tipo_comida' => 'Indonésia',
            'intervalo_preco' => '10-25€',
            'preco_medio' => 17.50,
            'morada' => 'Rua Bernardino Costa 21',
            'codigo_postal' => '1200-052',
            'telefone' => '+351 966 251 479',
            'data_registo' => '2026-12-01',
            'descricao' => 'Restaurante de comida indonésia localizado em Lisboa.',
        ]);

        // 9. Gelateria Italiana Fabio Lupi
        $lisboa->estabelecimentos()->create([
            'nome' => 'Gelateria Italiana Fabio Lupi',
            'cidade' => 'Cascais',
            'tipo_comida' => 'Gelataria',
            'intervalo_preco' => '5-10€',
            'preco_medio' => 7.50,
            'morada' => 'Avenida Valbom 10A',
            'codigo_postal' => '2750-508',
            'telefone' => '+351 214 839 775',
            'data_registo' => '2026-12-01',
            'descricao' => 'Gelataria italiana localizada em Cascais.',
        ]);

        // --------------------------------------------------
        // ESTABELECIMENTO DO DISTRITO DE AVEIRO
        // --------------------------------------------------

        // 10. Sabores Livres Aveiro (dados fictícios)
        $aveiro->estabelecimentos()->create([
            'nome' => 'Sabores Livres Aveiro',
            'cidade' => 'Aveiro',
            'tipo_comida' => 'Café e Pastelaria',
            'intervalo_preco' => '5-15€',
            'preco_medio' => 10.00,
            'morada' => 'Morada fictícia - a definir',
            'codigo_postal' => '0000-000',
            'telefone' => null,
            'data_registo' => '2026-12-01',
            'descricao' => 'Estabelecimento fictício criado para demonstração da plataforma.',
        ]);
    }
}