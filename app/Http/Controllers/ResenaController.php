<?php

namespace App\Http\Controllers;

use App\Models\Resena;
use Illuminate\Http\Request;

class ResenaController extends Controller
{

public function guardar(Request $request)
{
    if (!session()->has('usuario_id')) {
        return redirect()->route('acceso', ['tab' => 'login']);
    }

    $datos = $request->validate([
        'id_restaurante' => 'required|exists:cat_restaurante,id_restaurante',
        'titulo' => 'required|string|max:100',
        'comentario' => 'required|string',
        'calificacion' => 'required|integer|min:1|max:5',
    ]);

    $existeResena = Resena::where('id_usuario', session('usuario_id'))
        ->where('id_restaurante', $datos['id_restaurante'])
        ->exists();

    if ($existeResena) {
        return back()->with('error', 'Ya has publicado una reseña para este restaurante.');
    }

    Resena::create([
        'id_restaurante' => $datos['id_restaurante'],
        'id_usuario' => session('usuario_id'),
        'titulo' => $datos['titulo'],
        'comentario' => $datos['comentario'],
        'calificacion' => $datos['calificacion'],
    ]);

    return back()->with('success', '¡Tu reseña se publicó correctamente!');
}}