<?php

namespace Tests\Feature\Api;

use App\Models\Categoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CategoriaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('admin');
        Role::findOrCreate('estudiante');
    }

    public function test_puede_listar_y_consultar_categorias_publicamente(): void
    {
        Categoria::factory()->count(2)->create();

        $this->getJson('/api/categorias')
            ->assertStatus(200)
            ->assertJsonStructure(['data']);

        $categoria = Categoria::firstOrFail();

        $this->getJson("/api/categorias/{$categoria->id}")
            ->assertStatus(200);
    }

    public function test_admin_puede_crear_actualizar_y_eliminar_categoria(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        Sanctum::actingAs($admin);

        $createResponse = $this->postJson('/api/categorias', [
            'name' => 'Accesorios',
            'description' => 'Categoría de accesorios tecnológicos',
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonStructure([
                'mensaje',
                'datos',
            ]);

        $this->assertDatabaseHas('categorias', [
            'name' => 'Accesorios',
            'slug' => 'accesorios',
        ]);

        $categoria = Categoria::where('name', 'Accesorios')->firstOrFail();

        $this->putJson("/api/categorias/{$categoria->id}", [
            'name' => 'Accesorios y Gadgets',
            'description' => 'Categoría actualizada',
        ])->assertStatus(200)
            ->assertJsonStructure([
                'mensaje',
                'datos',
            ]);

        $this->assertDatabaseHas('categorias', [
            'id' => $categoria->id,
            'name' => 'Accesorios y Gadgets',
            'slug' => 'accesorios-y-gadgets',
        ]);

        $this->deleteJson("/api/categorias/{$categoria->id}")
            ->assertStatus(200)
            ->assertJsonStructure([
                'mensaje',
            ]);

        $this->assertDatabaseMissing('categorias', [
            'id' => $categoria->id,
        ]);
    }

    public function test_rol_no_admin_no_puede_crear_editar_ni_eliminar_categoria(): void
    {
        $estudiante = User::factory()->create();
        $estudiante->assignRole('estudiante');
        Sanctum::actingAs($estudiante);

        $categoria = Categoria::factory()->create([
            'name' => 'Ropa',
            'slug' => 'ropa',
            'description' => 'Ropa universitaria',
        ]);

        $this->postJson('/api/categorias', [
            'name' => 'Categoría Prohibida',
            'description' => 'Intento sin permiso',
        ])->assertStatus(403);

        $this->assertDatabaseMissing('categorias', [
            'name' => 'Categoría Prohibida',
        ]);

        $this->putJson("/api/categorias/{$categoria->id}", [
            'name' => 'Ropa Editada',
        ])->assertStatus(403);

        $this->deleteJson("/api/categorias/{$categoria->id}")
            ->assertStatus(403);

        $this->assertDatabaseHas('categorias', [
            'id' => $categoria->id,
            'name' => 'Ropa',
        ]);
    }
}
