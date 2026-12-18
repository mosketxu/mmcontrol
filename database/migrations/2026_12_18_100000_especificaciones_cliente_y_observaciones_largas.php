<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Peticiones de Milimétrica (18-dic-2026):
 *  - Marta: «Especificaciones cliente» en la ficha de Clientes (se muestra en Solicitud de presupuesto y Entrada de pedido).
 *  - Ismael: «Observaciones» de Packaging admite mucho más texto (de varchar(255) a text).
 */
return new class extends Migration
{
    private array $largas = [
        'ofertas' => 'observaciones',
        'oferta_detalles' => 'observaciones',
        'oferta_productos' => 'observaciones',
        'presupuesto_productos' => 'observaciones',
        'presupuestos' => 'observacionesexterno',
        'pedido_productos' => 'observaciones',
        'pedido_parciales' => 'observaciones',
    ];

    public function up(): void
    {
        DB::statement('ALTER TABLE entidades ADD COLUMN especificaciones TEXT NULL AFTER observaciones');
        foreach ($this->largas as $tabla => $col) {
            DB::statement("ALTER TABLE `$tabla` MODIFY `$col` TEXT NULL");
        }
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE entidades DROP COLUMN especificaciones');
        // Las observaciones se dejan como text: volver a varchar(255) podría truncar texto.
    }
};
