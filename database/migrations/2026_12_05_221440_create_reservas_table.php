<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reserva', function (Blueprint $table) {
            $table->increments('id_reserva');
            $table->unsignedInteger('id_cliente');
            $table->unsignedInteger('id_mesa');
            $table->date('fecha');
            $table->timestamps();

            $table->foreign('id_cliente', 'fk_reserva_cliente')
                  ->references('id_cliente')
                  ->on('cliente');

            $table->foreign('id_mesa', 'fk_reserva_mesa')
                  ->references('id_mesa')
                  ->on('mesa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reserva');
    }
};