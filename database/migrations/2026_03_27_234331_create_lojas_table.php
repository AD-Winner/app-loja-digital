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

        // Schema::defaultStringLength(191);
         Schema::create('lojas', function (Blueprint $table) {
            $table->id();
            // ATTRIBUTOS DE TABELA
            $table->string('cod_loja', 10)->nullable();
            $table->string('descricao_loja', 255)->nullable();
            $table->string('bairro_loja', 255)->nullable();
            $table->string('tel_loja', 100)->nullable();
            $table->boolean('is_active')->default(false);

            //Relacionamentos
            $table->foreignId('colaborador_id')->nullable()->constrained('colaboradors');
             $table->foreignId('gerente_id')->nullable()->constrained('users');
             $table->foreignId('regiao_id')->nullable()->constrained('regiaos');
             $table->foreignId('sector_id')->nullable()->constrained('sectors');

            // Auditoria
            $table->foreignId('inserted_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');

            $table->softDeletes();
            $table->timestamps();



           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lojas');

    }
};
