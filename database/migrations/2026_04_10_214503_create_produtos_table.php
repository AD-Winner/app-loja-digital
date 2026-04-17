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
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            $table->string('cod_produto', 50)->nullable()->unique();
            $table->string('nome_produto', 191);
            $table->string('descricao_produto', 191)->nullable();
            $table->decimal('preco_produto', 10,0)->nullable();


            //Relacionamentos
            $table->foreignId('colaborador_id')->nullable()->constrained('colaboradors');
             $table->foreignId('loja_id')->nullable()->constrained('lojas');
            //  $table->foreignId('fornecedor_id')->nullable()->constrained('fornecedors');

            $table->foreignId('inserted_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');

            $table->softDeletes(); // cria a coluna deleted_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
