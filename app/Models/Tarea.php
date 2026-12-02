<?php

/**
 * Modelo Tarea. Representa una fila de la tabla "tareas".
 *
 * @author  Jeferson Javier Tuqueres Quishpe
 * @date    02/12/2026
 * @version 1.0
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    /** Nombre de la tabla en la base de datos */
    protected $table = 'tareas';

    /** Campos que se pueden rellenar desde un formulario */
    protected $fillable = [
        'nif_cif', 'persona_contacto', 'telefono', 'descripcion', 'email',
        'direccion', 'poblacion', 'codigo_postal', 'provincia', 'estado',
        'operario', 'fecha_realizacion', 'anotaciones_anteriores',
        'anotaciones_posteriores', 'fichero_resumen',
    ];

    /** Para que las fechas se traten como fechas y no como texto */
    protected $casts = [
        'fecha_realizacion' => 'date',
    ];

    /**
     * Devuelve el nombre de la provincia a partir de su código INE.
     *
     * @return string
     */
    public function nombreProvincia(): string
    {
        return config('bunglebuild.provincias')[$this->provincia] ?? $this->provincia;
    }

    /**
     * Devuelve el estado con texto (por ejemplo "Pendiente" en vez de "P").
     *
     * @return string
     */
    public function nombreEstado(): string
    {
        return config('bunglebuild.estados')[$this->estado] ?? $this->estado;
    }
}
