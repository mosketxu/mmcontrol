<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Destino del cliente (entidad_destinos) elegido en la distribución: con él se rellena solo el albarán.
    public function up()
    {
        Schema::table('pedido_distribuciones', function (Blueprint $table) {
            $table->unsignedBigInteger('entidad_destino_id')->nullable()->after('pedido_id');
        });
    }

    public function down()
    {
        Schema::table('pedido_distribuciones', function (Blueprint $table) {
            $table->dropColumn('entidad_destino_id');
        });
    }
};
