<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the login account and the sample bunnies (no factory/fake(), so it works after --no-dev).
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => env('SEED_ADMIN_EMAIL') ?: 'admin@lapine.test']);
        $admin->fill([
            'name' => env('SEED_ADMIN_NAME') ?: 'Kurator LAPINE',
            'password' => Hash::make(env('SEED_ADMIN_PASSWORD') ?: 'password'),
        ]);
        $admin->email_verified_at ??= now();
        $admin->save();

        $this->call(BunnySeeder::class);
    }
}
