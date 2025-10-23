<?php

namespace App\Actions\Fortify;

use App\Models\Persona;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetUserPassword implements ResetsUserPasswords
{
    use PasswordValidationRules;

    /**
     * Validate and reset the user's forgotten password.
     *
     * @param  array<string, string>  $input
     */
    public function reset(Persona $user, array $input): void
    {
        Validator::make($input, [
            'contraseña' => $this->passwordRules(),
        ])->validate();

        $user->forceFill([
            'contraseña' => Hash::make($input['contraseña']),
        ])->save();
    }
}
