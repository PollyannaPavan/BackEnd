<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos_servicos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->text('descricao');
            $table->string('tipo', 20);
            $table->string('categoria', 50);
            $table->decimal('preco', 10, 2);
            $table->string('status')->default('ativo');
            $table->integer('duracao')->nullable();
            $table->integer('quantidade_estoque')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos_servicos');
    }
};