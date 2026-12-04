<?php

namespace Tests\Feature;

use App\Models\Imagen;
use App\Models\Restaurante;
use App\Models\Seccion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_active_restaurants_and_database_images_only(): void
    {
        $seccion = Seccion::query()->create([
            'nombre' => 'Mexicana',
            'slug' => 'mexicana',
        ]);

        $restaurante = Restaurante::query()->create([
            'id_seccion' => $seccion->id_seccion,
            'nombre' => 'Restaurante visible',
            'resena' => 'Opinion de prueba',
            'direccion' => 'Calle 47',
            'rango_precios' => '$$',
            'ubicacion_url' => 'https://maps.google.com/?q=Merida',
        ]);

        Restaurante::query()->create([
            'id_seccion' => $seccion->id_seccion,
            'nombre' => 'Restaurante oculto',
            'resena' => 'Opinion de prueba',
            'direccion' => 'Calle 48',
            'rango_precios' => '$$',
            'ubicacion_url' => 'https://maps.google.com/?q=Merida',
            'estatus' => false,
        ]);

        Imagen::query()->create([
            'id_restaurante' => $restaurante->id_restaurante,
            'ruta' => 'images/restaurante.png',
            'texto_alternativo' => 'Restaurante visible',
            'uso' => Imagen::USO_RESTAURANTE,
        ]);

        Imagen::query()->create([
            'ruta' => 'images/corredorgastro.png',
            'texto_alternativo' => 'Imagen principal',
            'uso' => Imagen::USO_PRINCIPAL,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Restaurante visible')
            ->assertDontSee('Restaurante oculto')
            ->assertSee(asset('images/restaurante.png'), false)
            ->assertSee(asset('images/corredorgastro.png'), false);

        $this->get(route('restaurantes.detalle', $restaurante->id_restaurante))
            ->assertOk()
            ->assertSee('Restaurante visible')
            ->assertSee(asset('images/restaurante.png'), false);
    }
}
