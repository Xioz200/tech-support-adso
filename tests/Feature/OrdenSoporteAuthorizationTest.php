<?php
namespace Tests\Feature;
use App\Models\OrdenSoporte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class OrdenSoporteAuthorizationTest extends TestCase
{
    use RefreshDatabase;
    public function test_aprendiz_puede_listar_pero_no_crear_ordenes(): void
    {
        $user=User::factory()->create(['role'=>'aprendiz']);
        $this->actingAs($user)->get(route('ordenes-soporte.index'))->assertOk();
        $this->actingAs($user)->get(route('ordenes-soporte.create'))->assertForbidden();
    }
    public function test_instructor_puede_crear_y_no_eliminar_ordenes(): void
    {
        $user=User::factory()->create(['role'=>'instructor']);
        $orden=OrdenSoporte::factory()->create();
        $this->actingAs($user)->get(route('ordenes-soporte.create'))->assertOk();
        $this->actingAs($user)->delete(route('ordenes-soporte.destroy',$orden))->assertForbidden();
    }
    public function test_administrador_puede_entrar_a_usuarios(): void
    {
        $admin=User::factory()->create(['role'=>'admin']);
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }
}
