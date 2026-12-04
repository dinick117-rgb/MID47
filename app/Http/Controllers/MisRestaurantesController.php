<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Restaurante;
use App\Models\Horario;
use App\Models\Imagen;

class MisRestaurantesController extends Controller
{
    public function index()
    {
        // Comprobar que haya una sesión iniciada
        if (!session()->has('usuario_id')) {
            return redirect()->route('acceso');
        }

        // Comprobar que el usuario sea dueño
        if (session('usuario_tipo') !== 'dueno') {
            return redirect()->route('inicio');
        }

        // Obtener los restaurantes aprobados del dueño
        $restaurantes = Restaurante::query()
            ->where('id_usuario', session('usuario_id'))
            ->where('solicitud', 'aprobado')
            ->where('estatus', true)
            ->with(['seccion', 'imagenes'])
            ->orderBy('nombre')
            ->get();

        return view('mis-restaurantes', compact('restaurantes'));
    }

    public function edit($id)
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('acceso');
        }

        if (session('usuario_tipo') !== 'dueno') {
            return redirect()->route('inicio');
        }

        $restaurante = Restaurante::query()
            ->where('id_restaurante', $id)
            ->where('id_usuario', session('usuario_id'))
            ->where('solicitud', 'aprobado')
            ->where('estatus', true)
            ->with(['seccion', 'imagenes', 'horarios'])
            ->firstOrFail();

        $secciones = \App\Models\Seccion::orderBy('nombre')->get();

        return view('mis-restaurantes-editar', compact('restaurante', 'secciones'));
}
    public function update(Request $request, $id)
    {
    if (!session()->has('usuario_id')) {
        return redirect()->route('acceso');
    }

    if (session('usuario_tipo') !== 'dueno') {
        return redirect()->route('inicio');
    }

    $restaurante = Restaurante::query()
        ->where('id_restaurante', $id)
        ->where('id_usuario', session('usuario_id'))
        ->where('solicitud', 'aprobado')
        ->where('estatus', true)
        ->with(['imagenes', 'horarios'])
        ->firstOrFail();

    $datos = $request->validate([
        'nombre' => 'required|string|max:150',
        'id_seccion' => 'required|exists:cat_secciones,id_seccion',
        'descripcion' => 'nullable|string',
        'direccion' => 'required|string|max:255',
        'rango_precios' => 'nullable|in:$,$$,$$$,$$$$',
        'telefono' => 'nullable|string|max:30',
        'instagram' => 'nullable|string|max:255',
        'facebook' => 'nullable|string|max:255',
        'tiktok' => 'nullable|string|max:255',

        'latitud' => 'required|numeric|between:20.9725,20.9815',
        'longitud' => 'required|numeric|between:-89.6225,-89.6085',

        'horarios' => 'required|array',
        'horarios.lunes' => 'required|array',
        'horarios.martes' => 'required|array',
        'horarios.miercoles' => 'required|array',
        'horarios.jueves' => 'required|array',
        'horarios.viernes' => 'required|array',
        'horarios.sabado' => 'required|array',
        'horarios.domingo' => 'required|array',
        'horarios.*.hora_apertura' => 'nullable|date_format:H:i',
        'horarios.*.hora_cierre' => 'nullable|date_format:H:i',
        'horarios.*.cerrado' => 'nullable|boolean',

        'photos' => 'nullable|array',
        'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

        'remove_photos' => 'nullable|array',
        'remove_photos.*' => 'integer',
    ]);

    // Obtener las fotografías que el dueño quiere eliminar
    $idsEliminar = $datos['remove_photos'] ?? [];

    $imagenesAEliminar = $restaurante->imagenes()
        ->whereIn('id_imagen', $idsEliminar)
        ->get();

    // Comprobar que todos los IDs pertenezcan a este restaurante
    if ($imagenesAEliminar->count() !== count(array_unique($idsEliminar))) {
        return back()
            ->withErrors(['remove_photos' => 'Una o más fotografías seleccionadas no son válidas.'])
            ->withInput();
    }

    // Comprobar el límite de 10 fotografías
    $actuales = $restaurante->imagenes->count();
    $nuevas = count($request->file('photos', []));
    $eliminadas = $imagenesAEliminar->count();

    if (($actuales - $eliminadas + $nuevas) > 10) {
        return back()
            ->withErrors([
                'photos' => 'Puedes tener un máximo de 10 fotografías. Actualmente tienes ' . $actuales . '.',
            ])
            ->withInput();
    }

    // Validar los horarios
    $diasSemana = [
        'lunes',
        'martes',
        'miercoles',
        'jueves',
        'viernes',
        'sabado',
        'domingo',
    ];

    foreach ($diasSemana as $dia) {
        $horario = $datos['horarios'][$dia];

        if (empty($horario['cerrado'])) {
            if (empty($horario['hora_apertura']) || empty($horario['hora_cierre'])) {
                return back()
                    ->withErrors([
                        'horarios' => 'Completa la apertura y el cierre de cada día, o marca el día como cerrado.',
                    ])
                    ->withInput();
            }

            if ($horario['hora_apertura'] >= $horario['hora_cierre']) {
                return back()
                    ->withErrors([
                        'horarios' => 'La hora de cierre debe ser posterior a la apertura.',
                    ])
                    ->withInput();
            }
        }
    }

    // Guardar cambios en la base de datos
    DB::transaction(function () use ($datos, $request, $restaurante, $diasSemana, $imagenesAEliminar) {

        $restaurante->update([
            'nombre' => $datos['nombre'],
            'id_seccion' => $datos['id_seccion'],
            'descripcion' => $datos['descripcion'] ?? null,
            'direccion' => $datos['direccion'],
            'rango_precios' => $datos['rango_precios'] ?? null,
            'telefono' => $datos['telefono'] ?? null,
            'instagram' => $datos['instagram'] ?? null,
            'facebook' => $datos['facebook'] ?? null,
            'tiktok' => $datos['tiktok'] ?? null,
            'latitud' => $datos['latitud'],
            'longitud' => $datos['longitud'],
            'ubicacion_url' => 'https://www.google.com/maps?q=' .
                $datos['latitud'] . ',' . $datos['longitud'],
        ]);

        // Actualizar los horarios de los siete días
        foreach ($diasSemana as $dia) {
            $horario = $datos['horarios'][$dia];
            $cerrado = !empty($horario['cerrado']);

            Horario::updateOrCreate(
                [
                    'id_restaurante' => $restaurante->id_restaurante,
                    'dia_semana' => $dia,
                ],
                [
                    'hora_apertura' => $cerrado ? null : $horario['hora_apertura'],
                    'hora_cierre' => $cerrado ? null : $horario['hora_cierre'],
                    'cerrado' => $cerrado,
                ]
            );
        }

        // Marcar como inactivas las fotografías seleccionadas
        foreach ($imagenesAEliminar as $imagen) {
            $imagen->update(['estatus' => false]);
        }

        // Agregar fotografías nuevas
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $foto) {
                $ruta = $foto->store('restaurantes', 'public');

                Imagen::create([
                    'id_restaurante' => $restaurante->id_restaurante,
                    'ruta' => 'storage/' . $ruta,
                    'texto_alternativo' => 'Fotografía de ' . $restaurante->nombre,
                    'uso' => Imagen::USO_RESTAURANTE,
                ]);
            }
        }
    });

    // Eliminar los archivos físicos después de guardar los cambios
    foreach ($imagenesAEliminar as $imagen) {
        $ruta = str_replace('storage/', '', $imagen->ruta);
        Storage::disk('public')->delete($ruta);
    }

    return redirect()
        ->route('mis-restaurantes')
        ->with('success', '¡La información de tu restaurante se actualizó correctamente!');
    }

}
