<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\Persona;
use Illuminate\Support\Facades\Hash;

class Registerrr extends Component
{
    public $nombre, $correo, $documento, $fecha_nacimiento, $contraseña, $contraseña_confirmation;

    protected $messages = [
        'nombre.required' => 'El nombre completo es obligatorio.',
        'nombre.regex' => 'El nombre solo puede contener letras y espacios.',
        'correo.required' => 'El correo electrónico es obligatorio.',
        'correo.email' => 'Debe ingresar un correo electrónico válido.',
        'correo.unique' => 'Este correo ya está registrado.',
        'documento.required' => 'La cédula es obligatoria.',
        'documento.regex' => 'La cédula debe contener solo números.',
        'documento.unique' => 'Esta cédula ya está registrada.',
        'contraseña.required' => 'La contraseña es obligatoria.',
        'contraseña.min' => 'La contraseña debe tener al menos 8 caracteres.',
        'contraseña.regex' => 'Debe incluir mayúsculas, minúsculas, números y símbolos especiales.',
        'contraseña.confirmed' => 'Las contraseñas no coinciden.',
        'contraseña_confirmation.same' => 'Las contraseñas no coinciden.',
    ];

    protected function rules()
    {
        return [
            'nombre' => ['required', 'string', 'max:255', 'regex:/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/'],
            'correo' => ['required', 'string', 'email', 'max:255', 'unique:persona,correo'],
            'documento' => ['required', 'string', 'max:20', 'unique:persona,documento', 'regex:/^[0-9]+$/'],
            'contraseña' => [
                'required', 'string', 'min:8',
                'regex:/[A-Z]/', 'regex:/[a-z]/',
                'regex:/[0-9]/', 'regex:/[@$!%*#?&]/',
                'confirmed'
            ],
            'contraseña_confirmation' => ['same:contraseña'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function register()
    {
        $validated = $this->validate();

        // Crear Persona como comprador por defecto (id_tipo_persona = 2)
        Persona::create([
            'nombre' => $this->nombre,
            'correo' => $this->correo,
            'documento' => $this->documento,
            'contraseña' => Hash::make($this->contraseña),
            'id_tipo_persona' => 2, // Comprador
        ]);

        session()->flash('success', '¡Registro exitoso! Ahora puedes iniciar sesión.');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.registerrr');
    }
}
