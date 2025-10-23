<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        {{-- Mostrar errores de validación --}}
        <x-validation-errors class="mb-4" />

        {{-- Mensaje de estado --}}
        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        {{-- Formulario de login --}}
<form wire:submit.prevent="login">

            {{-- Documento (Cédula) --}}
            <div>
                <x-label for="documento" value="{{ __('Cédula') }}" />
                <x-input id="documento" class="block mt-1 w-full" type="text" name="documento" :value="old('documento')" required autofocus autocomplete="username" />
            </div>

            {{-- Contraseña --}}
            <div class="mt-4">
                <x-label for="contraseña" value="{{ __('Contraseña') }}" />
                <x-input id="contraseña" class="block mt-1 w-full" type="password" name="contraseña" required autocomplete="current-password" />
            </div>

            {{-- Recordarme --}}
            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-gray-600">{{ __('Recordarme') }}</span>
                </label>
            </div>

            {{-- reCAPTCHA (opcional) --}}
            <div class="mt-4">
                {{-- Aquí puedes insertar tu reCAPTCHA --}}
                <div id="recaptcha" class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                @error('recaptcha')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Botón y enlace de contraseña --}}
            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                       href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif

                <x-button class="ms-4">
                    {{ __('Iniciar sesión') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>

    {{-- Scripts de reCAPTCHA --}}
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</x-guest-layout>
