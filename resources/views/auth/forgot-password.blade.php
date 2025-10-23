<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        {{-- Instrucciones --}}
        <div class="mb-4 text-sm text-gray-600">
            {{ __('¿Olvidaste tu contraseña? No hay problema. Solo ingresa tu correo electrónico y te enviaremos un enlace para restablecerla.') }}
        </div>

        {{-- Mensaje de estado --}}
        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        {{-- Errores de validación --}}
        <x-validation-errors class="mb-4" />

        {{-- Formulario de recuperación --}}
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            {{-- Correo --}}
            <div class="block">
                <x-label for="correo" value="{{ __('Correo electrónico') }}" />
                <x-input id="correo" class="block mt-1 w-full" type="email" name="correo" :value="old('correo')" required autofocus autocomplete="username" />
            </div>

            {{-- Botón enviar --}}
            <div class="flex items-center justify-end mt-4">
                <x-button>
                    {{ __('Enviar enlace para restablecer contraseña') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
