<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        // Normalize pasted Russian phone numbers before validating the full number.
        $digits = preg_replace('/\D/', '', (string) ($input['tel'] ?? ''));
        if (strlen($digits) === 10) {
            $digits = '7'.$digits;
        }
        if (strlen($digits) === 11 && in_array($digits[0], ['7', '8'], true)) {
            $input['tel'] = '+7 ('.substr($digits, 1, 3).') '.substr($digits, 4, 3).'-'.substr($digits, 7, 2).'-'.substr($digits, 9, 2);
        }

        Validator::make($input, [
            ...$this->profileRules(),
            'login' => ['required', 'string', 'alpha_dash:ascii', 'max:255', Rule::unique(User::class)],
            'password' => $this->passwordRules(),
        ])->validate();

        // role не передаётся: по умолчанию 'user' (default в миграции)
        return User::create(Arr::only($input, [
            'lastname',
            'firstname',
            'middlename',
            'tel',
            'email',
            'login',
            'password',
        ]));
    }
}
