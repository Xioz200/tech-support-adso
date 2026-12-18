<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class OrdenSoporte extends Model
{
    use HasFactory;
    protected $table = 'ordenes_soporte';
    protected $fillable = ['titulo','codigo_orden','referencia_solicitud','solicitante','categoria','prioridad','estado','descripcion','fecha_cierre'];
    protected function casts(): array { return ['fecha_cierre' => 'date']; }
    public const CATEGORIAS = ['Hardware','Software','Redes','Servidores','Otros'];
    public const PRIORIDADES = ['Baja','Media','Alta','Crítica'];
    public const ESTADOS = ['Abierta','En proceso','Resuelta','Cerrada'];
}
