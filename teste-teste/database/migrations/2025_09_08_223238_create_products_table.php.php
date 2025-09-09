<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // ID automático
            $table->string('name'); // Nome do produto
            $table->text('description')->nullable(); // Descrição (opcional)
            $table->decimal('price', 10, 2); // Preço com 2 casas decimais
            $table->integer('stock')->default(0); // Estoque, padrão = 0
            $table->string('category')->nullable(); // Categoria (opcional)
            $table->timestamps(); // created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};