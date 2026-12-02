<?php

/**
 * Regla de validación para comprobar si un NIF, NIE o CIF es correcto.
 *
 * @author  Jeferson Javier Tuqueres Quishpe
 * @date    02/12/2026
 * @version 1.0
 */

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NifCif implements ValidationRule
{
    /**
     * Laravel llama a este método al validar el campo.
     *
     * @param string  $attribute Nombre del campo
     * @param mixed   $value     Lo que ha escrito el usuario
     * @param Closure $fail      Función para avisar del error
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!self::esValido((string) $value)) {
            $fail('El NIF/CIF no es correcto.');
        }
    }

    /**
     * Comprueba si el texto es un DNI, NIE o CIF válido.
     *
     * @param string $valor
     * @return bool
     */
    public static function esValido(string $valor): bool
    {
        $valor = strtoupper(trim($valor));
        $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';

        // DNI: 8 números + letra
        if (preg_match('/^[0-9]{8}[A-Z]$/', $valor)) {
            $numero = (int) substr($valor, 0, 8);
            return $valor[8] === $letras[$numero % 23];
        }

        // NIE: X, Y o Z + 7 números + letra. La X vale 0, la Y 1 y la Z 2
        if (preg_match('/^[XYZ][0-9]{7}[A-Z]$/', $valor)) {
            $numero = (int) (strpos('XYZ', $valor[0]) . substr($valor, 1, 7));
            return $valor[8] === $letras[$numero % 23];
        }

        // CIF: letra + 7 números + control (número o letra)
        if (preg_match('/^[ABCDEFGHJNPQRSUVW][0-9]{7}[0-9A-J]$/', $valor)) {
            $suma = 0;
            for ($i = 1; $i <= 7; $i++) {
                $cifra = (int) $valor[$i];
                if ($i % 2 == 1) {
                    // posiciones impares: se multiplica por 2 y se suman sus cifras
                    $doble = $cifra * 2;
                    $suma += intdiv($doble, 10) + ($doble % 10);
                } else {
                    // posiciones pares: se suma tal cual
                    $suma += $cifra;
                }
            }
            $control = (10 - ($suma % 10)) % 10;
            $letraControl = 'JABCDEFGHI'[$control];

            return $valor[8] === (string) $control || $valor[8] === $letraControl;
        }

        return false;
    }
}
