<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('usuario_id')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = Usuario::query()
            ->where('username', trim($credentials['username']))
            ->first();
        $password = trim($credentials['password']);

        if (! $user || ! $this->passwordMatches($password, $user->password)) {
            return back()->withErrors([
                'username' => 'Las credenciales no son correctas.',
            ]);
        }

        if (! in_array((int) $user->tipo, [1, 5, 6], true)) {
            return back()->withErrors([
                'username' => 'Este tipo de usuario no tiene acceso.',
            ]);
        }

        $this->upgradePasswordIfNeeded($user, $password);

        $request->session()->regenerate();
        $request->session()->put([
            'usuario' => $user->username,
            'usuario_id' => $user->id,
            'tipo' => (int) $user->tipo,
            'nombre_completo' => trim($user->nombre.' '.$user->apellido),
        ]);

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request)
    {
        $request->session()->forget(['usuario', 'usuario_id', 'tipo', 'nombre_completo']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function passwordMatches(string $password, string $storedPassword): bool
    {
        $passwordInfo = password_get_info($storedPassword);

        if ($passwordInfo['algo'] !== null) {
            return password_verify($password, $storedPassword);
        }

        return hash_equals($storedPassword, $password);
    }

    private function upgradePasswordIfNeeded(Usuario $user, string $password): void
    {
        $passwordInfo = password_get_info($user->password);

        if ($passwordInfo['algo'] === null || password_needs_rehash($user->password, PASSWORD_DEFAULT)) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();
        }
    }
}
