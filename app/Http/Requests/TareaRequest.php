<?php

/**
 * Validación de los datos de una tarea.
 * La uso al AÑADIR y también al MODIFICAR, así no repito código.
 *
 * @author  Jeferson Javier Tuqueres Quishpe
 * @date    02/12/2026
 * @version 1.0
 */

namespace App\Http\Requests;

use App\Rules\NifCif;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TareaRequest extends FormRequest
{
    /**
     * De momento cualquiera puede usar el formulario (el login va más adelante).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas que tiene que cumplir cada campo.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'nif_cif'                => ['required', new NifCif()],
            'persona_contacto'       => ['required', 'max:100'],
            'telefono'               => ['required', 'regex:/^\+?[0-9][0-9 \-\.]{7,18}$/'],
            'descripcion'            => ['required'],
            'email'                  => ['required', 'email'],
            'direccion'              => ['nullable', 'max:150'],
            'poblacion'              => ['nullable', 'max:100'],
            'codigo_postal'          => ['nullable', 'digits:5'],
            'provincia'              => ['required', Rule::in(array_keys(config('bunglebuild.provincias')))],
            'estado'                 => ['required', Rule::in(array_keys(config('bunglebuild.estados')))],
            'operario'               => ['required', Rule::in(config('bunglebuild.operarios'))],
            'fecha_realizacion'      => ['required', 'date_format:d/m/Y', 'after:today'],
            'anotaciones_anteriores' => ['nullable'],
        ];
    }

    /**
     * Comprobación extra: el código postal tiene que empezar
     * por el código de la provincia (21xxx = Huelva).
     *
     * @param Validator $validator
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $cp = $this->input('codigo_postal');
            $provincia = $this->input('provincia');

            if ($cp && $provincia && !$validator->errors()->has('codigo_postal')
                && substr($cp, 0, 2) !== (string) $provincia) {
                $validator->errors()->add('codigo_postal', 'El código postal no corresponde a la provincia elegida.');
            }
        });
    }

    /**
     * Mensajes de error en español.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'required'                     => 'El campo :attribute es obligatorio.',
            'max'                          => 'El campo :attribute es demasiado largo.',
            'email'                        => 'El correo electrónico no tiene un formato válido.',
            'telefono.regex'               => 'El teléfono solo puede tener números, espacios, guiones o puntos.',
            'codigo_postal.digits'         => 'El código postal tiene que tener 5 números.',
            'in'                           => 'El valor elegido en :attribute no es válido.',
            'fecha_realizacion.date_format'=> 'La fecha tiene que tener el formato dd/mm/aaaa.',
            'fecha_realizacion.after'      => 'La fecha de realización tiene que ser posterior a hoy.',
        ];
    }

    /**
     * Nombres bonitos de los campos para los mensajes.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'nif_cif'           => 'NIF/CIF',
            'persona_contacto'  => 'persona de contacto',
            'telefono'          => 'teléfono',
            'descripcion'       => 'descripción',
            'email'             => 'correo electrónico',
            'codigo_postal'     => 'código postal',
            'provincia'         => 'provincia',
            'estado'            => 'estado',
            'operario'          => 'operario',
            'fecha_realizacion' => 'fecha de realización',
        ];
    }

    /**
     * Devuelve los datos ya validados y con la fecha
     * cambiada al formato de la base de datos (aaaa-mm-dd).
     *
     * @return array
     */
    public function datosTarea(): array
    {
        $datos = $this->validated();
        $datos['nif_cif'] = strtoupper($datos['nif_cif']);
        $datos['fecha_realizacion'] = Carbon::createFromFormat('d/m/Y', $datos['fecha_realizacion'])->format('Y-m-d');

        return $datos;
    }
}
