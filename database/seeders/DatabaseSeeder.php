<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // some users
        User::create([
            'name' => 'Lyria',
            'email' => 'thisisemail@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
        User::factory()->count(4)->create();

        // tasks sample
        $users = User::all();
        foreach ($users as $user) {
            Task::factory()->count(3)->create([
                'user_id' => $user->id
            ]);
        }
    }
}
