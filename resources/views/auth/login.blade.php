<x-guest-layout>
    <div class="text-center mt-5">
        <h2 class="text-2xl font-bold mb-4">Iniciar sesión con Google</h2>
        <a href="{{ route('social.redirect', ['provider' => 'google']) }}"
           class="btn btn-danger px-4 py-2 rounded shadow">
            Entrar con Google
        </a>
    </div>
</x-guest-layout>
