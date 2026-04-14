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
        Schema::table('users', function (Blueprint $table) {
            //
            //Relacionar o deleted_at com o mesmo modelo User para que quando adicionar mostrar quem adicionou usuario e quando eliminar mostrar quem eliminou o usuario

            $table->foreignId('inserted_by')->nullable()->constrained('users')->onDelete('set null')->after('last_seen');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null')->after('inserted_by');
            $table->foreignId('deleted_by')->nullable()->constrained('users')->onDelete('set null')->after('updated_by');


            $table->softDeletes(); // cria a coluna deleted_at

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropForeign(['inserted_by']);
            $table->dropForeign(['updated_by']);
            $table->dropForeign(['deleted_by']);    
        });
    }
};
