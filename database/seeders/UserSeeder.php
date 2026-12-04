<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
 
    public function run(): void
    {
        $accounts = [
            [
                'name' => env('ADMIN_DEMO_NAME', 'Admin'),
                'email' => env('ADMIN_DEMO_EMAIL', 'admintopup@gmail.com'),
                'password' => env('ADMIN_DEMO_PASSWORD', ''),
                'role' => 'admin',
            ],
            [
                'name' => env('STAFF_DEMO_NAME', 'Kasir'),
                'email' => env('STAFF_DEMO_EMAIL', 'stafftopup@gmail.com'),
                'password' => env('STAFF_DEMO_PASSWORD', ''),
                'role' => 'staff',
            ],
        ];

        foreach ($accounts as $account) {
            $plainPassword = $account['password'];
            $generated = false;

            if (! is_string($plainPassword) || $plainPassword === '') {
                $plainPassword = Str::random(14);
                $generated = true;
            }

            $user = User::firstOrNew(['email' => $account['email']]);
            $user->name = $account['name'];
            $user->password = Hash::make($plainPassword);
            $user->role = $account['role'];
            $user->email_verified_at = $user->email_verified_at ?? now();
            $user->save();

            if ($this->command) {
                $this->command->info("Akun {$account['role']} siap: {$account['email']}");
                if ($generated) {
                    $this->command->warn("Password {$account['role']} belum diatur di .env. Password sementara: {$plainPassword}");
                }
            }
        }
    }
}