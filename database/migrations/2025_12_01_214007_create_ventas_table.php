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
    Schema::create('ventas', function (Blueprint $table) {
        $table->id();
        $table->decimal('total', 10, 2);
        $table->decimal('efectivo_recibido', 10, 2)->nullable();
        $table->decimal('cambio', 10, 2)->nullable();
        $table->timestamps(); // created_at será la fecha y hora de la venta
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
