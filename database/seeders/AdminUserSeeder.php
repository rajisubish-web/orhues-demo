<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('orhues.admin_email');
        $password = config('orhues.admin_password');

        if (! $email || ! $password) {
            $this->command?->warn('AdminUserSeeder skipped: set ADMIN_EMAIL and ADMIN_PASSWORD in .env');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);

        // Never reset a password that was rotated after the first seed.
        if (! $user->exists) {
            $user->password = Hash::make($password);
        }

        $user->fill([
            'name' => 'Orhues Admin',
            'is_admin' => true,
            'email_verified_at' => now(),
        ])->save();
    }
}
