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

        Schema::defaultStringLength(191);
        Schema::create('regiaos', function (Blueprint $table) {
            $table->id();
            $table->string('cod_regiao', 2);
            $table->string('regiao', 20)->unique();
            $table->string('provincia', 20)->nullable();
            $table->string('observacao', 20)->nullable();
            $table->timestamps();
            //Set up of foreign key

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regiaos');
    }
};
