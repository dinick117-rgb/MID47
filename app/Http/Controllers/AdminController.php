<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // Obtener solicitudes pendientes
        $solicitudes = DB::table('cat_restaurante')
            ->join('cat_usuarios', 'cat_restaurante.id_usuario', '=', 'cat_usuarios.id_usuario')
            ->join('cat_secciones', 'cat_restaurante.id_seccion', '=', 'cat_secciones.id_seccion')
            ->where('cat_restaurante.solicitud', 'pendiente')
            ->select(
                'cat_restaurante.*',
                'cat_usuarios.nombre as solicitante',
                'cat_usuarios.email as correo',
                'cat_secciones.nombre as seccion'
            )
            ->orderByDesc('cat_restaurante.fecha_registro')
            ->get();

        // Contadores de solicitudes
        $pendientes = DB::table('cat_restaurante')
            ->where('solicitud', 'pendiente')
            ->count();

        $aprobadas = DB::table('cat_restaurante')
            ->where('solicitud', 'aprobado')
            ->count();

        $rechazadas = DB::table('cat_restaurante')
            ->where('solicitud', 'rechazado')
            ->count();

        return view('admin.index', compact(
            'solicitudes',
            'pendientes',
            'aprobadas',
            'rechazadas'
        ));
    }

    // Aprobar solicitud

public function aprobar($id)
{
    // Buscar la solicitud pendiente
    $restaurante = DB::table('cat_restaurante')
        ->where('id_restaurante', $id)
        ->where('solicitud', 'pendiente')
        ->first();

    if (!$restaurante) {
        return redirect()->route('admin.index')
            ->with('error', 'La solicitud no existe o ya fue revisada.');
    }

    // Aprobar y activar el restaurante
    DB::table('cat_restaurante')
        ->where('id_restaurante', $id)
        ->update([
            'solicitud' => 'aprobado',
            'estatus' => true
        ]);

    // Cambiar el tipo de usuario a dueño
    DB::table('cat_usuarios')
        ->where('id_usuario', $restaurante->id_usuario)
        ->update([
            'tipo' => 'dueno'
        ]);

    return redirect()->route('admin.index')
        ->with('success', '¡Restaurante aprobado! El usuario ahora es dueño.');
}


    // Rechazar solicitud
    public function rechazar($id)
    {
        $actualizado = DB::table('cat_restaurante')
            ->where('id_restaurante', $id)
            ->where('solicitud', 'pendiente')
            ->update([
                'solicitud' => 'rechazado',
                'estatus' => false
            ]);

        if (!$actualizado) {
            return redirect()->route('admin.index')
                ->with('error', 'La solicitud no existe o ya fue revisada.');
        }

        return redirect()->route('admin.index')
            ->with('success', 'La solicitud fue rechazada.');
    }
}
