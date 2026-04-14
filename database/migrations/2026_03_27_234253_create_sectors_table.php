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
        // Schema::create('sectors', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::defaultStringLength(191);
        Schema::create('sectors', function (Blueprint $table) {
            $table->id();
            $table->string('cod_sector', 3);
            $table->string('sector', 191)->unique();
            $table->string('observacao', 191)->nullable();
            $table->bigInteger('regiao_id')->unsigned()->nullable();
            //Set up of foreign key
            $table->foreign('regiao_id')->references('id')->on('regiaos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sectors');
    }
};
