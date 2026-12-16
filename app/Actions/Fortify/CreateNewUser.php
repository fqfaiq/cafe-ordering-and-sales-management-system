<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Support\Str;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'phone' => ['required', 'string', 'regex:/^[+]?[0-9][0-9 ()-]{5,19}$/', 'unique:users,phone'],
        ])->validate();

        $phone = preg_replace('/[^0-9+]/', '', $input['phone']) ?? $input['phone'];

        return User::create([
            'name' => $phone,
            'email' => $phone.'@phone.local',
            'phone' => $phone,
            'email_verified_at' => now(),
            'password' => Str::random(32),
        ]);
    }
}
