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
        Schema::create('despesas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_despesa', 50)->nullable()->unique();
            $table->string('motivo_despesa', 200)->nullable();
            $table->string('comprovativo_despesa', 191)->nullable();
            $table->decimal('valor_despesa', 10,0)->nullable();

            //Relacionamentos
            $table->foreignId('loja_id')->nullable()->constrained('lojas');
            $table->foreignId('colaborador_id')->nullable()->constrained('colaboradors');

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
        Schema::dropIfExists('despesas');
    }
};
