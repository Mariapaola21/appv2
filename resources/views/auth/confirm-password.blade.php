<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        {{-- Instrucciones --}}
        <div class="mb-4 text-sm text-gray-600">
            {{ __('Esta es un área segura de la aplicación. Por favor confirma tu contraseña antes de continuar.') }}
        </div>

        {{-- Errores de validación --}}
        <x-validation-errors class="mb-4" />

        {{-- Formulario de confirmación --}}
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            {{-- Contraseña --}}
            <div>
                <x-label for="contraseña" value="{{ __('Contraseña') }}" />
                <x-input id="contraseña" class="block mt-1 w-full" type="password" name="contraseña" required autocomplete="current-password" autofocus />
            </div>

            {{-- Botón confirmar --}}
            <div class="flex justify-end mt-4">
                <x-button class="ms-4">
                    {{ __('Confirmar') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
