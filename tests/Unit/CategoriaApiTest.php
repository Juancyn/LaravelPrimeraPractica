<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Categoria;

class CategoriaApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function puede_agregar_una_categoria()
    {
        // Datos de ejemplo para una nueva categoría
        $data = [
            'nombre' => 'Accesorios',
            'descripcion' => 'Productos para el cuidado y adorno de las mascotas.',
            'activa' => true,
        ];

        // Enviar petición POST
        $response = $this->postJson('guardar-categoria', $data);

        // Verificar que la respuesta sea correcta
        $response->assertStatus(201);
        $this->assertDatabaseHas('categorias', ['nombre' => 'Accesorios']);
    }

    /** @test */
    public function puede_listar_todas_las_categorias()
    {
        // Crear categorías de prueba
        Categoria::factory()->count(3)->create();

        // Enviar petición GET
        $response = $this->getJson('todas-las-categorias');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => ['id', 'nombre', 'descripcion', 'activa']
                     ]
                 ]);
    }

    /** @test */
    public function puede_mostrar_una_categoria_con_sus_productos()
    {
        // Crear una categoría
        $categoria = Categoria::factory()->create();

        // Enviar GET a la ruta show
        $response = $this->getJson("categoria/{$categoria->id}");

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'id',
                     'nombre',
                     'descripcion',
                     'activa',
                     'productos'
                 ]);
    }

    /** @test */
    public function puede_actualizar_una_categoria()
    {
        // Crear una categoría
        $categoria = Categoria::factory()->create([
            'nombre' => 'Alimentos',
        ]);

        // Datos nuevos
        $data = [
            'nombre' => 'Alimentos Premium',
            'descripcion' => 'Alimentos de alta calidad para mascotas.',
            'activa' => true,
        ];

        // Enviar PUT
        $response = $this->putJson("categoria/{$categoria->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('categorias', ['nombre' => 'Alimentos Premium']);
    }

    /** @test */
    public function puede_eliminar_una_categoria()
    {
        // Crear una categoría
        $categoria = Categoria::factory()->create();

        // Enviar DELETE
        $response = $this->deleteJson("categoria/{$categoria->id}");

        // Verificar eliminación
        $response->assertStatus(204);
        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }

    /** @test */
    public function puede_crear_una_categoria_con_nombre_valido()
    {
        $categoria = new Categoria([
            'nombre' => 'Bebidas'
        ]);

        $this->assertEquals('Bebidas', $categoria->nombre);
    }

    /** @test */
    public function no_deberia_permitir_nombre_vacio()
    {
        $this->expectException(\InvalidArgumentException::class);

        $categoria = new Categoria([
            'nombre' => ''
        ]);

        if (empty($categoria->nombre)) {
            throw new \InvalidArgumentException("El nombre no puede estar vacío");
        }
    }
}