<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateStaffUser extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'gardencare:create-staff
                            {--name= : Full name of the staff/gardener}
                            {--email= : Email address for the staff account}';

    /**
     * The console command description.
     */
    protected $description = 'Securely create a GardenCare Staff / Gardener account via CLI';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = trim((string) ($this->option('name') ?: $this->ask('Staff full name')));
        $email = Str::lower(trim((string) ($this->option('email') ?: $this->ask('Staff email address'))));
        $password = (string) $this->secret('Password (min 8 chars, mixed case + number)');
        $confirm = (string) $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirm,
        ], [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $staff = new User();
        $staff->name = $name;
        $staff->email = $email;
        $staff->password = Hash::make($password);
        $staff->role = User::ROLE_STAFF;
        $staff->save();

        $this->info("Staff account created successfully for {$staff->email} (ID: {$staff->id}).");
        return self::SUCCESS;
    }
}
