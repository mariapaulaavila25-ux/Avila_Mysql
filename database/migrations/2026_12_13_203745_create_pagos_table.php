<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->string('cc', 20);
            $table->decimal('pago_mensual', 12, 2);
            $table->date('fecha_pago');
            $table->string('ip_cliente', 45);
            $table->timestamps();

            $table->foreign('cc')->references('cc')->on('clientes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
