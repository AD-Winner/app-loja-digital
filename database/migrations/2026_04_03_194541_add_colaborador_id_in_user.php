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
            //CHave estrangeira para relacionar o usuário com um colaborador
                $table->foreignId('colaborador_id')->nullable()->after('sector_id')->constrained('colaboradors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
                $table->dropForeign(['colaborador_id']);
                $table->dropColumn('colaborador_id');
        });
    }
};
