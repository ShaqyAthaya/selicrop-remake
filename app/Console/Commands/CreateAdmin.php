<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

#[Signature('app:create-admin')]
#[Description('Create or update the single administrator account')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $username = trim((string) $this->ask('Admin username'));
        $name = trim((string) $this->ask('Admin name'));
        $password = (string) $this->secret('Admin password');

        try {
            validator(
                ['username' => $username, 'name' => $name, 'password' => $password],
                [
                    'username' => ['required', 'alpha_dash', 'max:80'],
                    'name' => ['required', 'string', 'max:255'],
                    'password' => ['required', Password::min(12)->mixedCase()->numbers()->symbols()],
                ],
            )->validate();
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                foreach ($messages as $message) {
                    $this->components->error($message);
                }
            }

            return self::FAILURE;
        }

        $admin = Admin::query()->first() ?? new Admin;
        $admin->fill([
            'name' => $name,
            'username' => $username,
            'password' => $password,
        ])->save();

        $this->components->info('Admin account created or updated.');

        return self::SUCCESS;
    }
}
