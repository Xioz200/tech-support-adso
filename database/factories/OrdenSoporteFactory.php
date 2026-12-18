<?php
namespace Database\Factories;
use App\Models\OrdenSoporte;
use Illuminate\Database\Eloquent\Factories\Factory;
class OrdenSoporteFactory extends Factory
{
    protected $model=OrdenSoporte::class;
    public function definition(): array
    {
        $estado=fake()->randomElement(OrdenSoporte::ESTADOS);
        return [
            'titulo'=>fake()->sentence(5),
            'codigo_orden'=>'OTS-'.fake()->unique()->numerify('#####'),
            'referencia_solicitud'=>'SOL-'.fake()->unique()->numerify('#####'),
            'solicitante'=>fake()->name(),
            'categoria'=>fake()->randomElement(OrdenSoporte::CATEGORIAS),
            'prioridad'=>fake()->randomElement(OrdenSoporte::PRIORIDADES),
            'estado'=>$estado,
            'descripcion'=>fake()->text(250),
            'fecha_cierre'=>in_array($estado,['Resuelta','Cerrada'],true) ? fake()->date() : null,
        ];
    }
}
