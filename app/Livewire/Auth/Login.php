<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Models\Persona;

class Login extends Component
{
    public $documento;
    public $contraseña;
    public $remember = false;
    public $recaptcha;

    // Reglas de validación
    protected $rules = [
        'documento' => 'required|string',
        'contraseña' => 'required|string',
    ];

    public function login()
    {
        // Validar campos
        $this->validate();

        // Validar reCAPTCHA
        if (!$this->recaptcha) {
            $this->addError('recaptcha', 'Por favor completa el reCAPTCHA.');
            return;
        }

        $verify = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $this->recaptcha,
            'remoteip' => request()->ip(),
        ])->json();

        if (empty($verify['success']) || $verify['success'] === false) {
            $this->addError('recaptcha', 'Verificación reCAPTCHA fallida. Intenta de nuevo.');
            return;
        }

        // Buscar persona por documento
        $persona = Persona::where('documento', $this->documento)->first();

        if (!$persona || !Hash::check($this->contraseña, $persona->contraseña)) {
            $this->addError('documento', 'Las credenciales no coinciden.');
            return;
        }

        // Loguear usuario
        Auth::login($persona, $this->remember);

        session()->regenerate();

        // Redirección según rol
        if ($persona->esAdministrador()) {
            $this->redirect(route('eventos.index')); // Admin → gestión de eventos
            return;
        }

        $this->redirect(route('dashboard')); // Comprador → dashboard
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
