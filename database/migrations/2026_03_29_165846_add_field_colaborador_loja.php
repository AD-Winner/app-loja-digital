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
        //

            Schema::create('tipo_colaboradors', function (Blueprint $table) {
                $table->id();
                $table->string('tipo', 50)->unique(); //Empresa / Individual
                $table->timestamps();
            });


            Schema::create('tipo_lojas', function (Blueprint $table) {
                $table->id();
                $table->string('tipo', 50)->unique(); //Empresa | Loja / Distribuidor, Armazem, Boutique, etc
                $table->timestamps();
            });


            Schema::create('tipo_trasacaos', function (Blueprint $table) {
                $table->id();
                $table->string('tipo', 20)->unique();
                $table->timestamps();
            });

              Schema::create('estado_trasacaos', function (Blueprint $table) {
                $table->id();
                $table->string('estado', 20)->unique(); // Compra | Venda | Empréstimo | Troca | Devolução
                $table->timestamps();
            });

            Schema::table('colaboradors', function (Blueprint $table) {
                $table->string('nif', 15)->nullable()->after('sigla');
                $table->string('morada', 100)->nullable()->after('denominacao');


                $table->foreignId('tipo_id', 10)->nullable()->constrained('tipo_colaboradors');
                $table->foreignId('regiao_id')->nullable()->constrained('regiaos');
                 $table->foreignId('sector_id')->nullable()->constrained('sectors');
            });


             Schema::table('lojas', function (Blueprint $table) {
                $table->foreignId('tipo_id')->nullable()->constrained('tipo_lojas');

            });
    }

    /**
     * Reverse the migrations.
     */


    public function down(): void
{
    /**
     * Reverter alterações na tabela lojas
     */
    Schema::table('lojas', function (Blueprint $table) {
        // Remover FK
        $table->dropForeign(['tipo_id']);

        // Remover coluna
        $table->dropColumn('tipo_id');
    });

    /**
     * Reverter alterações na tabela colaboradors
     */
    Schema::table('colaboradors', function (Blueprint $table) {
        // Remover FKs
        $table->dropForeign(['tipo_id']);
        $table->dropForeign(['regiao_id']);
        $table->dropForeign(['sector_id']);

        // Remover colunas
        $table->dropColumn(['tipo_id', 'regiao_id', 'sector_id']);
        $table->dropColumn(['nif', 'morada']);
    });

    /**
     * Remover tabelas criadas
     */
        Schema::dropIfExists('estado_transacaos');
        Schema::dropIfExists('tipo_transacaos');
        Schema::dropIfExists('tipo_lojas');
        Schema::dropIfExists('tipo_colaboradors');
}

};
