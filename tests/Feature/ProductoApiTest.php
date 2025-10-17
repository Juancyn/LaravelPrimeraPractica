<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function puede_agregar_un_producto()
    {
        // Primero creamos una categoría (requerida por el producto)
        $categoria = Categoria::factory()->create();

        $data = [
            'nombre' => 'Laptop Lenovo',
            'descripcion' => 'Laptop gamer de alto rendimiento',
            'precio' => 1299.99,
            'stock' => 10,
            'sku' => 'LAP12345',
            'categoria_id' => $categoria->id,
            'activo' => true,
        ];

        $response = $this->postJson('guardar-producto', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment([
                     'nombre' => 'Laptop Lenovo',
                     'precio' => 1299.99,
                 ]);

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Laptop Lenovo',
        ]);
    }

    /** @test */
    public function puede_consultar_todos_los_productos()
    {
        // Creamos algunos productos de prueba
        $categoria = Categoria::factory()->create();
        Producto::factory()->count(3)->create(['categoria_id' => $categoria->id]);

        $response = $this->getJson('todos-los-productos');

        $response->assertStatus(200)
                 ->assertJsonStructure(['data']); // porque paginaste en el controlador
    }

    /** @test */
    public function puede_eliminar_un_producto()
    {
        $categoria = Categoria::factory()->create();
        $producto = Producto::factory()->create(['categoria_id' => $categoria->id]);

        $response = $this->deleteJson('producto/' . $producto->id);

        $response->assertStatus(204);

        $this->assertDatabaseMissing('productos', [
            'id' => $producto->id,
        ]);
    }
}
