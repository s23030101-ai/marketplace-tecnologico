<?php

namespace Tests\Feature\Api;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('crear productos', 'web');

        $vendedor = Role::findOrCreate('vendedor', 'web');
        $vendedor->givePermissionTo('crear productos');

        Role::findOrCreate('comprador', 'web');
    }

    public function test_puede_listar_y_consultar_productos(): void
    {
        Producto::factory()->count(2)->create();

        $this->getJson('/api/productos')
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $producto = Producto::firstOrFail();

        $this->getJson("/api/productos/{$producto->id}")
            ->assertStatus(200);
    }

    public function test_usuario_con_permiso_puede_crear_producto(): void
    {
        $user = User::factory()->create();
        $user->assignRole('vendedor');
        $user->givePermissionTo('crear productos');
        Sanctum::actingAs($user);

        $categoria = Categoria::factory()->create();

        $payload = [
            'user_id' => $user->id,
            'category_id' => $categoria->id,
            'name' => 'Teclado Mecánico',
            'description' => 'Teclado mecánico para pruebas',
            'price' => 899.00,
            'stock' => 10,
            'is_active' => true,
        ];

        $response = $this->postJson('/api/productos', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'mensaje',
                'datos',
            ]);

        $this->assertDatabaseHas('productos', [
            'name' => 'Teclado Mecánico',
        ]);
    }

    public function test_usuario_sin_permiso_no_puede_crear_producto(): void
    {
        $user = User::factory()->create();
        $user->assignRole('comprador');
        Sanctum::actingAs($user);

        $categoria = Categoria::factory()->create();

        $response = $this->postJson('/api/productos', [
            'user_id' => $user->id,
            'category_id' => $categoria->id,
            'name' => 'Producto No Autorizado',
            'description' => 'Intento sin permiso',
            'price' => 300.00,
            'stock' => 5,
            'is_active' => true,
        ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('productos', [
            'name' => 'Producto No Autorizado',
        ]);
    }

    public function test_puede_actualizar_y_eliminar_producto(): void
    {
        $producto = Producto::factory()->create([
            'name' => 'Mouse Inicial',
        ]);

        $this->putJson("/api/productos/{$producto->id}", [
            'name' => 'Mouse Actualizado',
        ])->assertStatus(200)
            ->assertJsonStructure([
                'mensaje',
                'datos',
            ]);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'name' => 'Mouse Actualizado',
        ]);

        $this->deleteJson("/api/productos/{$producto->id}")
            ->assertStatus(200)
            ->assertJsonStructure([
                'mensaje',
            ]);

        $this->assertDatabaseMissing('productos', [
            'id' => $producto->id,
        ]);
    }
}
