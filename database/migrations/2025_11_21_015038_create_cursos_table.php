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
    Schema::create('cursos', function (Blueprint $table) {
        $table->id();

        $table->string('name'); 
        // varchar(255)

        $table->text('description');
        // texto largo (más de 255 caracteres)

        $table->text('category');
        // texto largo también; puedes ponerlo en español si deseas

        $table->timestamps();
    });

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
