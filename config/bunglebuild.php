<?php

/**
 * Configuración propia de la aplicación Bunglebuild.
 * Aquí guardo las listas fijas que uso en los formularios.
 *
 * @author  Jeferson Javier Tuqueres Quishpe
 * @date    02/12/2026
 * @version 1.0
 */

return [

    /** Tareas que se ven en cada página de la lista */
    'tareas_por_pagina' => 10,

    /** Operarios de la empresa (no hace falta guardarlos en la BBDD) */
    'operarios' => [
        'Juan Pérez',
        'Carlos Gómez',
        'Lucía Martín',
        'Antonio Ruiz',
    ],

    /** Estados posibles de una tarea */
    'estados' => [
        'B' => 'Esperando ser aprobada',
        'P' => 'Pendiente',
        'R' => 'Realizada',
        'C' => 'Cancelada',
    ],

    /** Provincias con su código del INE (son los 2 primeros números del código postal) */
    'provincias' => [
        '01' => 'Araba/Álava', '02' => 'Albacete', '03' => 'Alicante', '04' => 'Almería',
        '05' => 'Ávila', '06' => 'Badajoz', '07' => 'Illes Balears', '08' => 'Barcelona',
        '09' => 'Burgos', '10' => 'Cáceres', '11' => 'Cádiz', '12' => 'Castellón',
        '13' => 'Ciudad Real', '14' => 'Córdoba', '15' => 'A Coruña', '16' => 'Cuenca',
        '17' => 'Girona', '18' => 'Granada', '19' => 'Guadalajara', '20' => 'Gipuzkoa',
        '21' => 'Huelva', '22' => 'Huesca', '23' => 'Jaén', '24' => 'León',
        '25' => 'Lleida', '26' => 'La Rioja', '27' => 'Lugo', '28' => 'Madrid',
        '29' => 'Málaga', '30' => 'Murcia', '31' => 'Navarra', '32' => 'Ourense',
        '33' => 'Asturias', '34' => 'Palencia', '35' => 'Las Palmas', '36' => 'Pontevedra',
        '37' => 'Salamanca', '38' => 'Santa Cruz de Tenerife', '39' => 'Cantabria', '40' => 'Segovia',
        '41' => 'Sevilla', '42' => 'Soria', '43' => 'Tarragona', '44' => 'Teruel',
        '45' => 'Toledo', '46' => 'Valencia', '47' => 'Valladolid', '48' => 'Bizkaia',
        '49' => 'Zamora', '50' => 'Zaragoza', '51' => 'Ceuta', '52' => 'Melilla',
    ],
];
