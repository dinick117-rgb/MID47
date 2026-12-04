<?php

namespace App\Http\Controllers;

use App\Models\Imagen;
use App\Models\Restaurante;
use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class RestauranteController extends Controller
{
    public function store(Request $request)
    {
        // Comprobar que el usuario haya iniciado sesión.
        if (!session()->has('usuario_id')) {
            return redirect()->route('acceso');
        }

        /*
         * Normalizar las fotografías recibidas.
         * Un input file vacío puede llegar como UploadedFile con UPLOAD_ERR_NO_FILE.
         * Esos elementos se eliminan para no intentar guardarlos.
         */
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

        // Verificar que cada archivo recibido tenga un temporal válido y legible.
        foreach ($photos as $foto) {
            $rutaTemporal = $foto->getPathname();

            if (
                !$foto->isValid() ||
                !$rutaTemporal ||
                !is_file($rutaTemporal) ||
                !is_readable($rutaTemporal)
            ) {
                $mensaje = $foto->getErrorMessage();

                return back()
                    ->withErrors([
                        'photos' => 'No se pudo cargar una de las fotografías. Vuelve a seleccionarla. ' . $mensaje,
                    ])
                    ->withInput();
            }
        }

        // Sustituir la colección original por la lista de archivos válidos.
        $request->files->set('photos', $photos);

        // Validar los datos del formulario.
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

            // Validar los horarios.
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

        // Comprobar que los horarios sean correctos.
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
            $cerrado = !empty($horario['cerrado']);

            // Si el día no está cerrado, debe tener ambas horas.
            if (!$cerrado) {
                if (
                    empty($horario['hora_apertura']) ||
                    empty($horario['hora_cierre'])
                ) {
                    return back()
                        ->withErrors([
                            "horarios.$dia" => "Debes indicar la hora de apertura y cierre de $dia, o marcarlo como cerrado.",
                        ])
                        ->withInput();
                }

                // La hora de cierre debe ser posterior a la apertura.
                if ($horario['hora_cierre'] <= $horario['hora_apertura']) {
                    return back()
                        ->withErrors([
                            "horarios.$dia" => "La hora de cierre de $dia debe ser posterior a la hora de apertura.",
                        ])
                        ->withInput();
                }
            }
        }

        /*
         * Guardar las fotografías en una ruta absoluta.
         * Esto evita depender de UploadedFile::store() / FilesystemAdapter,
         * que es donde se estaba produciendo "Path must not be empty".
         */
        $directorioFotos = storage_path('app/public/restaurantes');

        if (!is_dir($directorioFotos)) {
            if (!mkdir($directorioFotos, 0775, true) && !is_dir($directorioFotos)) {
                return back()
                    ->withErrors([
                        'photos' => 'No se pudo crear la carpeta de almacenamiento de fotografías: ' . $directorioFotos,
                    ])
                    ->withInput();
            }
        }

        if (!is_writable($directorioFotos)) {
            return back()
                ->withErrors([
                    'photos' => 'La carpeta de fotografías no tiene permisos de escritura: ' . $directorioFotos,
                ])
                ->withInput();
        }

        // Se guardan las rutas para poder borrar archivos si la transacción falla.
        $archivosGuardados = [];
 try {
            DB::transaction(function () use ($datos, $photos, $diasSemana, $directorioFotos, &$archivosGuardados) {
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

                    'ubicacion_url' => 'https://www.google.com/maps?q='
                        . $datos['latitud'] . ',' . $datos['longitud'],

                    'solicitud' => 'pendiente',
                    'estatus' => false,
                ]);

                // Mover cada fotografía y registrar su ruta en la base de datos.
                foreach ($photos as $foto) {
                    if (!$foto->isValid() || !is_file($foto->getPathname())) {
                        throw new \RuntimeException('Una fotografía dejó de estar disponible antes de guardarse.');
                    }

                    $extension = $foto->guessExtension() ?: $foto->getClientOriginalExtension() ?: 'jpg';
                    $extension = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $extension));
                    $nombreArchivo = Str::uuid()->toString() . '.' . $extension;

                    $archivoDestino = $directorioFotos . DIRECTORY_SEPARATOR . $nombreArchivo;
                    $foto->move($directorioFotos, $nombreArchivo);

                    if (!is_file($archivoDestino)) {
                        throw new \RuntimeException('No se pudo confirmar que la fotografía se guardó en el destino.');
                    }

                    $archivosGuardados[] = $archivoDestino;
                    $rutaRelativa = 'restaurantes/' . $nombreArchivo;

                    Imagen::create([
                        'id_restaurante' => $restaurante->id_restaurante,
                        'ruta' => 'storage/' . $rutaRelativa,
                        'texto_alternativo' => 'Fotografía de ' . $restaurante->nombre,
                        'uso' => Imagen::USO_RESTAURANTE,
                    ]);
                }

                // Guardar los horarios de los siete días.
                foreach ($diasSemana as $dia) {
                    $horario = $datos['horarios'][$dia];
                    $cerrado = !empty($horario['cerrado']);

                    Horario::create([
                        'id_restaurante' => $restaurante->id_restaurante,
                        'dia_semana' => $dia,
                        'hora_apertura' => $cerrado ? null : $horario['hora_apertura'],
                        'hora_cierre' => $cerrado ? null : $horario['hora_cierre'],
                        'cerrado' => $cerrado,
                    ]);
                }
            });
        } catch (Throwable $e) {
            // Si algo falla, eliminar las fotografías que ya se habían movido.
            foreach ($archivosGuardados as $archivo) {
                if (is_file($archivo)) {
                    @unlink($archivo);
                }
            }

            report($e);

            return back()
                ->withErrors([
                    'photos' => 'No se pudo completar el registro del restaurante. Revisa storage/logs/laravel.log para conocer el detalle.',
                ])
                ->withInput();
        }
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
                    ),
                ];
            });

        return response()->json($restaurantes);
    }
}
