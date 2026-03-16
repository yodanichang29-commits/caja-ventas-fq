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
    Schema::create('detalle_ventas', function (Blueprint $table) {
        $table->id();

        $table->foreignId('venta_id')
              ->constrained('ventas')
              ->onDelete('cascade');

        $table->foreignId('producto_id')
              ->nullable()
              ->constrained('productos')
              ->nullOnDelete();

        $table->string('descripcion');                  // lo que aparecerá en el ticket
        $table->decimal('cantidad', 10, 2);
        $table->decimal('precio_unitario', 10, 2);
        $table->decimal('subtotal', 10, 2);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_ventas');
    }
};
