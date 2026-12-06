<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Agrega campo fotos (múltiples imágenes) a la tabla productos.
     * Se almacenan en disco público según Cambios.txt Requisito 2.
     */
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->json('fotos')->nullable()->after('existencia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn('fotos');
        });
    }
};
