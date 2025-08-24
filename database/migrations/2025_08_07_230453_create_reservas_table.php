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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->string('numeroReserva');
            $table->date('fechaEntrada');
            $table->date('fechaSalida');

            // Clave foránea habitaciones
            $table->unsignedBigInteger('habitacion_id');
            $table->foreign('habitacion_id')->references('id')->on('habitacions')->onDelete('cascade');

            // Clave foránea huesped
            $table->unsignedBigInteger('huesped_id');
            $table->foreign('huesped_id')->references('id')->on('huespeds')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
