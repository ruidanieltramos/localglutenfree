<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cria a tabela dos estabelecimentos.
        Schema::create('estabelecimentos', function (Blueprint $table) {
            $table->id();

            // Liga cada estabelecimento ao respetivo distrito.
            $table->foreignId('distrito_id')
                ->constrained('distritos')
                ->cascadeOnDelete();

            // Informação principal do estabelecimento.
            $table->string('nome', 150);
            $table->string('cidade', 100);
            $table->string('tipo_comida', 100);

            // Informação sobre preços.
            $table->string('intervalo_preco', 50);
            $table->decimal('preco_medio', 8, 2)->nullable();

            // Contactos e localização.
            $table->string('morada', 255);
            $table->string('codigo_postal', 20)->nullable();
            $table->string('telefone', 30)->nullable();

            // Data de registo e descrição.
            $table->date('data_registo')->nullable();
            $table->text('descricao')->nullable();

            // Datas de criação e atualização.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Remove a tabela caso seja necessário reverter a migration.
        Schema::dropIfExists('estabelecimentos');
    }
};