<?php

namespace App\Http\Controllers;

use App\Models\Imagen;
use App\Models\Restaurante;
use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class RestauranteController extends Controller
{
    public function store(Request $request)
    {
        // Comprobar que el usuario haya iniciado sesión
        if (!session()->has('usuario_id')) {
            return redirect()->route('acceso');
        }

        // Normalizar las fotografías recibidas.
        // Un input type="file" vacío puede llegar como UploadedFile con UPLOAD_ERR_NO_FILE.
        // No debemos intentar guardar esos objetos porque no tienen archivo temporal real.
        $photos = $request->file('photos', []);

        if ($photos instanceof UploadedFile) {
            $photos = [$photos];
        }

        if (!is_array($photos)) {
            $photos = [];
        }

        $photos = array_values(array_filter($photos, function ($foto) {
            return $foto instanceof UploadedFile
                && $foto->getError() !== UPLOAD_ERR_NO_FILE;
        }));

        foreach ($photos as $foto) {
            if (!$foto->isValid() || $foto->getRealPath() === false || $foto->getRealPath() === '') {
                return back()
                    ->withErrors([
                        'photos' => 'No se pudo cargar una de las fotografías. Vuelve a seleccionarla. Detalle: ' . $foto->getErrorMessage()
                    ])
                    ->withInput();
            }
        }

        // Actualizar la colección de archivos para que la validación ignore
        // los campos de archivo que llegaron vacíos desde el navegador.
        $request->files->set('photos', $photos);

        // Validar los datos del formulario
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'id_seccion' => 'required|exists:cat_secciones,id_seccion',
            'descripcion' => 'required|string',
            'direccion' => 'required|string|max:255',
            'rango_precios' => 'required|string|max:50',

            'telefono' => 'nullable|string|max:20',
            'instagram' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',

            'latitud' => 'required|numeric|between:20.9725,20.9815',
            'longitud' => 'required|numeric|between:-89.6225,-89.6085',

            'photos' => 'nullable|array|max:10',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

            // Validar los horarios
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
        ]);

        // Comprobar que los horarios sean correctos
        $diasSemana = [
            'lunes',
            'martes',
            'miercoles',
            'jueves',
            'viernes',
            'sabado',
            'domingo'
        ];

        foreach ($diasSemana as $dia) {

            $horario = $datos['horarios'][$dia];
            $cerrado = !empty($horario['cerrado']);

            // Si el día no está cerrado, debe tener ambas horas
            if (!$cerrado) {

                if (
                    empty($horario['hora_apertura']) ||
                    empty($horario['hora_cierre'])
                ) {
                    return back()
                        ->withErrors([
                            "horarios.$dia" =>
                                "Debes indicar la hora de apertura y cierre de $dia, o marcarlo como cerrado."
                        ])
                        ->withInput();
                }

                // La hora de cierre debe ser posterior a la apertura
                if ($horario['hora_cierre'] <= $horario['hora_apertura']) {

                    return back()
                        ->withErrors([
                            "horarios.$dia" =>
                                "La hora de cierre de $dia debe ser posterior a la hora de apertura."
                        ])
                        ->withInput();
                }
            }
        }

        // Guardar el restaurante, sus fotografías y sus horarios
        DB::transaction(function () use ($datos, $photos, $diasSemana) {

            $restaurante = Restaurante::create([
                'id_usuario' => session('usuario_id'),
                'id_seccion' => $datos['id_seccion'],
                'nombre' => $datos['nombre'],
                'descripcion' => $datos['descripcion'],
                'direccion' => $datos['direccion'],
                'rango_precios' => $datos['rango_precios'],

                'telefono' => $datos['telefono'] ?? null,
                'instagram' => $datos['instagram'] ?? null,
                'facebook' => $datos['facebook'] ?? null,
                'tiktok' => $datos['tiktok'] ?? null,

                'latitud' => $datos['latitud'],
                'longitud' => $datos['longitud'],

                'ubicacion_url' => 'https://www.google.com/maps?q=' .
                    $datos['latitud'] . ',' . $datos['longitud'],

                'solicitud' => 'pendiente',
                'estatus' => false,
            ]);

            // Guardar únicamente fotografías válidas y con archivo temporal real.
            foreach ($photos as $foto) {
                $ruta = $foto->store('restaurantes', 'public');

                if (!$ruta) {
                    throw new \RuntimeException('No fue posible guardar una fotografía del restaurante.');
                }

                Imagen::create([
                    'id_restaurante' => $restaurante->id_restaurante,
                    'ruta' => 'storage/' . $ruta,
                    'texto_alternativo' => 'Fotografía de ' . $restaurante->nombre,
                    'uso' => Imagen::USO_RESTAURANTE,
                ]);
            }

            // Guardar los horarios de los siete días
            foreach ($diasSemana as $dia) {

                $horario = $datos['horarios'][$dia];

                $cerrado = !empty($horario['cerrado']);

                Horario::create([
                    'id_restaurante' => $restaurante->id_restaurante,
                    'dia_semana' => $dia,

                    'hora_apertura' => $cerrado
                        ? null
                        : $horario['hora_apertura'],

                    'hora_cierre' => $cerrado
                        ? null
                        : $horario['hora_cierre'],

                    'cerrado' => $cerrado,
                ]);
            }

        });

        return redirect()
            ->route('inicio')
            ->with(
                'success',
                '¡Tu solicitud se envió correctamente! Un administrador revisará la información de tu restaurante.'
            );
    }

    public function buscar(Request $request)
    {
        $texto = $request->input('q');

        if (!$texto || strlen($texto) < 1) {
            return response()->json([]);
        }

        $restaurantes = Restaurante::where('estatus', true)
            ->where('solicitud', 'aprobado')
            ->whereHas('seccion')
            ->where('nombre', 'LIKE', '%' . $texto . '%')
            ->select('id_restaurante', 'nombre')
            ->limit(6)
            ->get()
            ->map(function ($restaurante) {
                return [
                    'nombre' => $restaurante->nombre,
                    'url' => route(
                        'restaurantes.detalle',
                        $restaurante->id_restaurante
                    )
                ];
            });

        return response()->json($restaurantes);
    }
}
