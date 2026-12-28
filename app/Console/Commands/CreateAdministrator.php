<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateAdministrator extends Command
{
    protected $signature = 'portfolio:create-admin';

    protected $description = 'Create a portfolio administrator account';

    public function handle(): int
    {
        $name = $this->ask('Administrator name');

        $email = Str::lower(
            trim((string) $this->ask('Email address'))
        );

        $password = $this->secret('Password');

        $confirmation = $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if (strlen($password) > 72) {
            $this->error('Password must not exceed 72 bytes.');

            return self::FAILURE;
        }

        $user = new User();

        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->is_admin = true;

        $user->save();

        $this->info('Administrator created successfully.');

        return self::SUCCESS;
    }
}
