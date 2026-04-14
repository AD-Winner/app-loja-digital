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
            Schema::create('colaboradors', function (Blueprint $table) {
            $table->id();
            $table->string('sigla', 10)->unique()->nullable(true);
            $table->string('denominacao', 100)->unique()->nullable(true);
            $table->string('contacto', 50)->nullable(true);
            $table->string('email', 50)->nullable(true);
            $table->string('logo')->nullable(); // Adiciona a coluna 'imagem'
            $table->boolean('is_active')->default(false);
            $table->string('observacao', 100)->nullable(true);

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
        Schema::dropIfExists('colaboradors');
    }
};
