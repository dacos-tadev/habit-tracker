<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $noTimeZone = 'We could not detect your time zone. Check that JavaScript is on, then reload the page.';

        $data = Validator::make($input, [
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', Password::default(), 'confirmed'],
            // all_with_bc admite nombres antiguos, como Asia/Calcutta, que envían algunos navegadores.
            'timezone' => ['required', 'string', 'timezone:all_with_bc'],
        ], [
            'timezone.required' => $noTimeZone,
            'timezone.timezone' => $noTimeZone,
        ])->validate();

        return User::create($data);
    }
}
