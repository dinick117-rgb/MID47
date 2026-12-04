<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AccesoController extends Controller
{
    private function validarRecaptcha(Request $request, string $accion): bool
    {
        $token = $request->input('recaptcha_token');
        $secret = config('services.recaptcha.secret_key');

        if (!$token || !$secret) {
            return false;
        }

        try {
            $respuesta = Http::asForm()
                ->timeout(5)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]);

            if (!$respuesta->successful()) {
                return false;
            }

            $resultado = $respuesta->json();

            return ($resultado['success'] ?? false) === true
                && ($resultado['action'] ?? '') === $accion
                && ($resultado['hostname'] ?? '') === $request->getHost()
                && ($resultado['score'] ?? 0) >= config('services.recaptcha.threshold', 0.5);

        } catch (\Exception $e) {
            return false;
        }
    }

    public function registro(Request $request)
    {
        if (!$this->validarRecaptcha($request, 'register')) {
            return back()
                ->withInput($request->except('password', 'password_confirmation', 'recaptcha_token'))
                ->with('error', 'No pudimos verificar tu solicitud. Inténtalo nuevamente.');
        }

        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:cat_usuarios,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Ingresa tu nombre completo.',
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado. Inicia sesión.',
            'password.required' => 'Ingresa una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $idUsuario = DB::table('cat_usuarios')->insertGetId([
            'nombre' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
            'estatus' => true,
            'tipo' => 'usuario',
            'fecha_registro' => now(),
        ], 'id_usuario');

        $request->session()->regenerate();
        $request->session()->put('usuario_id', $idUsuario);
        $request->session()->put('usuario_nombre', $datos['name']);
        $request->session()->put('usuario_tipo', 'usuario');

        return redirect()->route('inicio')
            ->with('success', '¡Tu cuenta ha sido creada correctamente!');
    }

    public function login(Request $request)
    {
        if (!$this->validarRecaptcha($request, 'login')) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'No pudimos verificar tu solicitud. Inténtalo nuevamente.');
        }

        $datos = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $usuario = DB::table('cat_usuarios')
            ->where('email', $datos['email'])
            ->first();

        if (!$usuario) {
            return redirect()
                ->route('acceso', ['tab' => 'login'])
                ->with('error', 'No encontramos una cuenta con ese correo. ¡Regístrate para continuar!');
        }

        if (!$usuario->estatus) {
            return back()->with('error', 'Esta cuenta se encuentra desactivada.');
        }

        if (!Hash::check($datos['password'], $usuario->password)) {
            return back()->with('error', 'La contraseña ingresada es incorrecta.');
        }

        $request->session()->regenerate();
        $request->session()->put('usuario_id', $usuario->id_usuario);
        $request->session()->put('usuario_nombre', $usuario->nombre);
        $request->session()->put('usuario_tipo', $usuario->tipo);

        return redirect()->route('inicio')
            ->with('success', '¡Bienvenido de nuevo!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'usuario_id',
            'usuario_nombre',
            'usuario_tipo'
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')
            ->with('success', 'Has cerrado sesión correctamente.');
    }
}
