<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productores', function (Blueprint $table) {
            $table->id();
            $table->string('comite');
            $table->string('sector_comunidad');
            $table->string('genero')->default('Masculino');
            $table->string('dni')->unique();
            $table->string('ubigeo')->nullable();
            $table->string('telefono')->nullable();
            $table->string('nombres_completos');
            $table->string('codigo')->nullable();
            $table->string('n_padron')->nullable();
            $table->string('direccion')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('nivel_academico');
            $table->date('fecha_ingreso_cert')->nullable();
            $table->date('fecha_ingreso_emp')->nullable();
            $table->string('ruc')->nullable();
            $table->string('status')->default('Activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('productores');
    }
};
