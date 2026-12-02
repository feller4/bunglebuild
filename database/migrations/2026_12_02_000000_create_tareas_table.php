<?php

/**
 * Migración que crea la tabla "tareas".
 * Se ejecuta con: php artisan migrate
 *
 * @author  Jeferson Javier Tuqueres Quishpe
 * @date    02/12/2026
 * @version 1.0
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla con todos los campos que pide el enunciado.
     */
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            $table->string('nif_cif', 9);
            $table->string('persona_contacto', 100);
            $table->string('telefono', 20);
            $table->text('descripcion');
            $table->string('email', 100);
            $table->string('direccion', 150)->nullable();
            $table->string('poblacion', 100)->nullable();
            $table->char('codigo_postal', 5)->nullable();
            $table->char('provincia', 2);            // código INE
            $table->char('estado', 1)->default('P'); // B, P, R o C
            $table->string('operario', 50);
            $table->date('fecha_realizacion');
            $table->text('anotaciones_anteriores')->nullable();
            $table->text('anotaciones_posteriores')->nullable();
            $table->string('fichero_resumen')->nullable();
            // created_at = fecha de creación (se rellena sola)
            $table->timestamps();
        });
    }

    /**
     * Borra la tabla (para deshacer la migración).
     */
    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
