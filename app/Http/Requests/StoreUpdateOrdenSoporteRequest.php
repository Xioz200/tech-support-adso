<?php
namespace App\Http\Requests;
use App\Models\OrdenSoporte;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreUpdateOrdenSoporteRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        $orden = $this->route('orden');
        $id = $orden instanceof OrdenSoporte ? $orden->id : $orden;
        return [
            'titulo'=>['required','string','max:120'],
            'codigo_orden'=>['required','string','max:40',Rule::unique('ordenes_soporte','codigo_orden')->ignore($id)],
            'referencia_solicitud'=>['required','string','max:120',Rule::unique('ordenes_soporte','referencia_solicitud')->ignore($id)],
            'solicitante'=>['required','string','max:120'],
            'categoria'=>['required',Rule::in(OrdenSoporte::CATEGORIAS)],
            'prioridad'=>['required',Rule::in(OrdenSoporte::PRIORIDADES)],
            'estado'=>['required',Rule::in(OrdenSoporte::ESTADOS)],
            'descripcion'=>['required','string','max:500'],
            'fecha_cierre'=>['nullable','date'],
        ];
    }
    public function messages(): array
    {
        return [
            '*.required'=>'El campo :attribute es obligatorio.',
            'codigo_orden.unique'=>'El código de orden ya está registrado.',
            'referencia_solicitud.unique'=>'La referencia de solicitud ya está registrada.',
            'titulo.max'=>'El título no puede superar 120 caracteres.',
            'descripcion.max'=>'La descripción no puede superar 500 caracteres.',
            'categoria.in'=>'La categoría seleccionada no es válida.',
            'prioridad.in'=>'La prioridad seleccionada no es válida.',
            'estado.in'=>'El estado seleccionado no es válido.',
            'fecha_cierre.date'=>'La fecha de cierre debe ser una fecha válida.',
        ];
    }
    public function attributes(): array
    {
        return ['titulo'=>'título','codigo_orden'=>'código de orden','referencia_solicitud'=>'referencia','solicitante'=>'solicitante','categoria'=>'categoría','prioridad'=>'prioridad','estado'=>'estado','descripcion'=>'descripción','fecha_cierre'=>'fecha de cierre'];
    }
}
