<?php

namespace App\Actions\Fortify;

use App\Models\Persona;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): Persona
    {
        Validator::make($input, [
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'string', 'email', 'max:255', 'unique:persona,correo'],
            'documento' => ['required', 'string', 'max:20', 'unique:persona,documento'],
            'contraseña' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        return Persona::create([
            'nombre' => $input['nombre'],
            'correo' => $input['correo'],
            'documento' => $input['documento'],
            'contraseña' => Hash::make($input['contraseña']),
            'id_tipo_persona' => 2, // 👈 asumiendo que 2 = comprador

        ]);
    }
}
