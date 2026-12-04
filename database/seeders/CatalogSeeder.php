<?php

namespace Database\Seeders;

use App\Models\Imagen;
use App\Models\Seccion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Mexicana',
            'Yucateca',
            'Asiática',
            'Mediterránea',
            'Cafetería',
            'Eventos',
        ] as $nombre) {
            Seccion::withoutGlobalScope('active_status')->firstOrCreate(
                ['slug' => Str::slug($nombre)],
                ['nombre' => $nombre]
            );
        }

        Imagen::withoutGlobalScope('active_status')->firstOrCreate(
            [
                'uso' => Imagen::USO_PRINCIPAL,
                'ruta' => 'images/corredorgastro.png',
            ],
            ['texto_alternativo' => 'Corredor gastronómico de Mérida']
        );
    }
}
