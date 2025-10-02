<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;

class SocialController extends Controller
{
    public function redirect(string $provider)
{
    return Socialite::driver($provider)
        ->with(['prompt' => 'select_account']) // 👈 fuerza selector de cuenta
        ->redirect();
}
    public function callback(string $provider, Request $request)
    {
        try {
            // Agrega el stateless
            $socialUser = Socialite::driver($provider)->stateless()->user();


            $user = User::updateOrCreate(
                [
                    'provider_id' => $socialUser->getId(),
                    'provider'    => $provider,
                ],
                [
                    'name'     => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Sin Nombre',
                    'email'    => $socialUser->getEmail(),
                    'password' => bcrypt(Str::random(16)),
                    'rol'      => $this->resolveRole($socialUser->getEmail()),
                ]
            );


            Auth::login($user);
            return $this->redirectByRole($user);
        } catch (\Throwable $e) {
            Log::error("Socialite callback error ({$provider}): {$e->getMessage()}");
            return redirect()->route('login')
                ->withErrors('Error al iniciar sesión con ' . ucfirst($provider));
        }
    }


    private function resolveRole(?string $email): string
    {
        $admins = ['tecoso66@gmail.com', 'soporte@midominio.com'];
        return $email && in_array($email, $admins) ? 'ADMIN' : 'USER';
    }


    private function redirectByRole(User $user)
    {
        return $user->rol === 'ADMIN'
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended('/');
    }
}
