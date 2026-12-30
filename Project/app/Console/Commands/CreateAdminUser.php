<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'gardencare:create-admin
                            {--name= : Administrator full name}
                            {--email= : Administrator email address}
                            {--password= : Administrator password (min 8 chars, mixed case & number)}';

    /**
     * The console command description.
     */
    protected $description = 'Securely create or promote a GardenCare Administrator account via CLI';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Administrator Name', 'System Administrator');
        $email = $this->option('email') ?: $this->ask('Administrator Email');
        $password = $this->option('password') ?: $this->secret('Administrator Password (min 8 chars, letters, mixed case, numbers)');

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ],
            [
                'name' => ['required', 'string', 'min:2', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', Password::min(8)->letters()->mixedCase()->numbers()],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => strtolower(trim($email))]);
        $user->name = trim($name);
        $user->password = Hash::make($password);
        $user->role = User::ROLE_ADMIN;
        $user->email_verified_at = $user->email_verified_at ?? now();
        $user->save();

        $this->info("Administrator account ready for {$user->email} (Role: {$user->role}).");

        return self::SUCCESS;
    }
}
