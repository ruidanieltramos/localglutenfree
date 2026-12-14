<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cria a tabela dos Estabelecimentos
        Schema::create('estabelecimentos', function (Blueprint $table) {
            $table->id();

            // Liga cada Estabelecimento ao respetivo Distrito
            $table->foreignId('distrito_id')
                ->constrained('distritos')
                ->cascadeOnDelete();

            // Dados principais do Estabelecimento
            $table->string('nome', 150);
            $table->string('cidade', 100);
            $table->string('tipo_comida', 100);

            // Informação sobre os Preços
            $table->string('intervalo_preco', 50);
            $table->decimal('preco_medio', 8, 2)->nullable();

            // Morada e Contactos
            $table->string('morada', 255);
            $table->string('codigo_postal', 20)->nullable();
            $table->string('telefone', 30)->nullable();

            // Data de Registo e Descrição
            $table->date('data_registo')->nullable();
            $table->text('descricao')->nullable();

            // Datas de criação e atualização
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Elimina a tabela dos Estabelecimentos
        Schema::dropIfExists('estabelecimentos');
    }
};