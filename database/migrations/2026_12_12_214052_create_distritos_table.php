<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cria a tabela dos Distritos
        Schema::create('distritos', function (Blueprint $table) {
            $table->id();

            // Nome do Distrito
            $table->string('nome', 100);

            // Slug utilizado nos endereços das páginas
            $table->string('slug')->unique();

            // Datas de criação e atualização
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Elimina a tabela dos distritos
        Schema::dropIfExists('distritos');
    }
};