<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = \App\Models\User::factory()->create([
            'name' => 'Student Developer',
            'email' => 'student@prolib.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        $this->call([
            ProjectSeeder::class,
        ]);
    }
}
