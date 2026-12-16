<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Membuat akun administrator CMS Mafaza';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nama administrator'));
        $email = Str::lower(trim((string) $this->ask('Email administrator')));

        $identityValidator = Validator::make(
            ['name' => $name, 'email' => $email],
            [
                'name' => ['required', 'string', 'max:150'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            ],
            [
                'name.required' => 'Nama administrator wajib diisi.',
                'email.required' => 'Email administrator wajib diisi.',
                'email.email' => 'Format email administrator tidak valid.',
                'email.unique' => 'Email tersebut sudah digunakan.',
            ]
        );

        if ($identityValidator->fails()) {
            foreach ($identityValidator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password (minimal 10 karakter, huruf dan angka)');
        $confirmation = (string) $this->secret('Ulangi password');

        $passwordValidator = Validator::make(
            [
                'password' => $password,
                'password_confirmation' => $confirmation,
            ],
            [
                'password' => ['required', 'string', 'confirmed', Password::min(10)->letters()->numbers()],
            ],
            [
                'password.required' => 'Password wajib diisi.',
                'password.confirmed' => 'Konfirmasi password tidak sesuai.',
                'password.min' => 'Password minimal 10 karakter.',
                'password.letters' => 'Password harus mengandung huruf.',
                'password.numbers' => 'Password harus mengandung angka.',
            ]
        );

        if ($passwordValidator->fails()) {
            foreach ($passwordValidator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $this->info('Akun administrator berhasil dibuat: '.$email);

        return self::SUCCESS;
    }
}
