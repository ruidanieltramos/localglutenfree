<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cria a tabela dos distritos.
        Schema::create('distritos', function (Blueprint $table) {
            $table->id();

            // Nome do distrito.
            $table->string('nome', 100);

            // Identificador único utilizado nos endereços.
            $table->string('slug')->unique();

            // Datas de criação e atualização.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Remove a tabela caso seja necessário reverter a migration.
        Schema::dropIfExists('distritos');
    }
};