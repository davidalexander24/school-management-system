<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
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
        User::query()->updateOrCreate([
            'email' => 'admin@atlasacademy.local',
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
        ]);

        User::query()->updateOrCreate([
            'email' => 'staff@atlasacademy.local',
        ], [
            'name' => 'Staff User',
            'password' => Hash::make('Staff123!'),
            'role' => 'staff',
        ]);

        if (Student::query()->count() === 0) {
            Student::factory(24)->create();
        }
    }
}
