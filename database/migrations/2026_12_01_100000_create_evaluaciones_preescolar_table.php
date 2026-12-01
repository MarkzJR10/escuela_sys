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
        Schema::create('evaluaciones_preescolar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade');
            $table->string('ciclo', 20);
            $table->string('grado', 20);
            $table->string('rubro_key', 100);
            $table->unsignedTinyInteger('trimestre');
            $table->string('valor', 20)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['alumno_id', 'ciclo', 'rubro_key', 'trimestre'], 'eval_preescolar_unique');
            $table->index(['alumno_id', 'ciclo']);
            $table->index(['grado', 'ciclo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluaciones_preescolar');
    }
};
