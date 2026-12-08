<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ContentSeeder::class);

        $email = env('ADMIN_EMAIL', 'admin@example.com');
        if (! User::query()->where('email', $email)->exists()) {
            $password = env('ADMIN_PASSWORD') ?: Str::password(16);
            $user = User::query()->create(['name' => 'Administrator', 'email' => $email, 'password' => $password]);
            $user->forceFill(['is_admin' => true])->save();

            if (! env('ADMIN_PASSWORD')) {
                $this->command?->warn("Admin user {$email} created with a random password: {$password}");
                $this->command?->warn('Change it after first login, or set ADMIN_PASSWORD before seeding.');
            }
        }
    }
}
