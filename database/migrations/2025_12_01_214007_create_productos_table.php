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
    Schema::create('productos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->decimal('precio_a', 10, 2)->nullable();
        $table->decimal('precio_b', 10, 2)->nullable();
        $table->decimal('precio_c', 10, 2)->nullable();
        $table->decimal('precio_d', 10, 2)->nullable();
        $table->boolean('favorito')->default(false);                 // para fijar productos arriba
        $table->unsignedBigInteger('cantidad_vendida')->default(0);  // para "más vendidos"
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
