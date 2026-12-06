<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Agrega el ticket (imagen privada) y estado ('pendiente', 'validada') a la tabla ventas.
     * Ticket se almacena en disco privado y se sirve mediante controlador autorizado.
     */
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('ticket')->nullable()->after('total');
            $table->string('estado')->default('pendiente')->after('ticket'); // 'pendiente', 'validada', etc.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn(['ticket', 'estado']);
        });
    }
};
