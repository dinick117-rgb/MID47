<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use App\Models\Imagen;
use App\Models\Restaurante as RestauranteModel;
use App\Models\Seccion;

use App\Http\Controllers\AccesoController;
use App\Http\Controllers\RestauranteController;

use App\Http\Controllers\AdminController;

use App\Http\Controllers\MisRestaurantesController;

use App\Http\Controllers\ResenaController;

// Página de bienvenida
Route::get('/welcome', function () {
    return view('welcome');
});


// Página de inicio
Route::get('/', function () {

    $restaurantes = RestauranteModel::query()
        ->where('estatus', true)
        ->whereHas('seccion')
        ->with(['seccion', 'imagenes'])
        ->orderBy('nombre')
        ->get();

    $secciones = Seccion::query()
        ->orderBy('nombre')
        ->get();

    $imagenPrincipal = Imagen::query()
        ->where('uso', Imagen::USO_PRINCIPAL)
        ->orderByDesc('id_imagen')
        ->first();

    $infoCorredor = DB::table('cat_contenido')
        ->join('cat_paginas', 'cat_contenido.id_pagina', '=', 'cat_paginas.id_pagina')
        ->where('cat_paginas.slug', 'inicio')
        ->where('cat_contenido.estatus', 1)
        ->select('cat_contenido.titulo', 'cat_contenido.contenido')
        ->first();

    return view('inicio', compact(
        'restaurantes',
        'secciones',
        'imagenPrincipal',
        'infoCorredor'
    ));

})->name('inicio');


// Página de restaurantes
Route::get('/restaurantes', function () {

    $secciones = Seccion::query()
        ->where('estatus', true)
        ->orderBy('nombre')
        ->get();

    $restaurantes = RestauranteModel::query()
        ->where('estatus', true)
        ->whereHas('seccion')
        ->with(['seccion', 'imagenes'])
        ->orderBy('nombre')
        ->get();

    return view('restaurantes', compact('secciones', 'restaurantes'));

})->name('restaurantes');


// Página Sobre MID 47
Route::get('/sobre-mid', function () {

    $sobreNosotros = DB::table('cat_contenido')
        ->join('cat_paginas', 'cat_contenido.id_pagina', '=', 'cat_paginas.id_pagina')
        ->where('cat_paginas.slug', 'sobre-mid')
        ->where('cat_contenido.estatus', 1)
        ->select('cat_contenido.titulo', 'cat_contenido.contenido')
        ->first();

    return view('sobre', compact('sobreNosotros'));

})->name('sobre');


// Mostrar formulario de acceso
Route::get('/acceso', function () {
    return view('acceso');
})->name('acceso');


// Procesar inicio de sesión
Route::post('/login', [AccesoController::class, 'login'])
    ->name('login');


// Procesar registro
Route::post('/registro', [AccesoController::class, 'registro'])
    ->name('registro');


// Cerrar sesión
Route::post('/logout', [AccesoController::class, 'logout'])
    ->name('logout');


// Formulario para publicar restaurante
Route::get('/publicar-restaurante', function () {

    if (!session()->has('usuario_id')) {
        return redirect()->route('acceso');
    }

    $secciones = Seccion::query()
        ->where('estatus', true)
        ->orderBy('nombre')
        ->get();

    return view('publicar', compact('secciones'));

})->name('publicar');

// Detalle de restaurante
Route::get('/restaurantes/{id}', function ($id) {

    $restaurante = RestauranteModel::query()
        ->where('estatus', true)
        ->where('solicitud', 'aprobado')
        ->whereHas('seccion')
        ->with(['seccion', 'imagenes', 'horarios'])
        ->findOrFail($id);

    $resenas = $restaurante->resenas()
        ->with('usuario')
        ->where('estatus', true)
        ->orderBy('fecha_registro', 'desc')
        ->get();

return view('restaurantes.detalle', compact('restaurante', 'resenas'));

})->name('restaurantes.detalle');

// Guardar nuevo restaurante
Route::post('/restaurantes', [RestauranteController::class, 'store'])
    ->name('restaurantes.store');

// Panel exclusivo para administradores
Route::get('/admin', function () {

    if (!session()->has('usuario_id')) {
        return redirect()->route('acceso');
    }

    if (session('usuario_tipo') !== 'admin') {
        return redirect()->route('inicio')
            ->with('error', 'No tienes permisos para acceder a esta sección.');
    }

    return app(AdminController::class)->index();

})->name('admin.index');


// Aprobar solicitud de restaurante
Route::post('/admin/restaurantes/{id}/aprobar', function ($id) {
    if (!session()->has('usuario_id')) {
        return redirect()->route('acceso');
    }

    if (session('usuario_tipo') !== 'admin') {
        return redirect()->route('inicio');
    }

    return app(AdminController::class)->aprobar($id);

})->name('admin.aprobar');


// Rechazar solicitud de restaurante
Route::post('/admin/restaurantes/{id}/rechazar', function ($id) {
    if (!session()->has('usuario_id')) {
        return redirect()->route('acceso');
    }

    if (session('usuario_tipo') !== 'admin') {
        return redirect()->route('inicio');
    }

    return app(AdminController::class)->rechazar($id);

})->name('admin.rechazar');

Route::get('/buscar-restaurantes', [RestauranteController::class, 'buscar'])
    ->name('restaurantes.buscar');

// Panel de restaurantes del dueño
Route::get('/mis-restaurantes', [MisRestaurantesController::class, 'index'])
    ->name('mis-restaurantes');

Route::get('/mis-restaurantes/{id}/editar', [MisRestaurantesController::class, 'edit'])
    ->name('mis-restaurantes.editar');

Route::put('/mis-restaurantes/{id}/actualizar', [MisRestaurantesController::class, 'update'])
    ->name('mis-restaurantes.actualizar');

Route::post('/resenas', [ResenaController::class, 'guardar'])
    ->name('resenas.guardar');