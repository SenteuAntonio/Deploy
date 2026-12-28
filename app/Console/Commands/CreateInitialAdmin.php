<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;
use RuntimeException;

class CreateInitialAdmin extends Command
{
    protected $signature = 'admin:create-initial';

    protected $description = 'Create the first deployment manager administrator';

    public function handle(): int
    {
        if (User::where('is_admin', true)->exists()) {
            $this->error('An administrator already exists. Initial setup is locked.');
            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Administrator name'));
        $email = Str::lower(trim((string) $this->ask('Administrator email')));

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            [
                'name' => ['required', 'string', 'min:2', 'max:120'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = (string) $this->secret('Administrator password');
        $confirmation = (string) $this->secret('Confirm administrator password');

        if ($password === '' || ! hash_equals($password, $confirmation)) {
            $this->error('Passwords are empty or do not match.');
            return self::FAILURE;
        }

        $passwordValidator = Validator::make(
            ['password' => $password],
            ['password' => ['required', 'string', Password::min(14)->mixedCase()->numbers()->symbols()]]
        );

        if ($passwordValidator->fails()) {
            foreach ($passwordValidator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if (User::where('is_admin', true)->exists()) {
            $this->error('An administrator was created during setup. Aborting.');
            return self::FAILURE;
        }

        try {
            $user = new User();

            $user->forceFill([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'is_admin' => true,
                'email_verified_at' => now(),
            ]);

            $user->save();
        } catch (RuntimeException $exception) {
            report($exception);
            $this->error('Administrator creation failed. Check the application log.');
            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Initial administrator created successfully.');
        $this->line('Email: '.$user->email);
        $this->warn('Sign in and complete two-factor authentication enrollment before accessing the dashboard.');

        return self::SUCCESS;
    }
}
