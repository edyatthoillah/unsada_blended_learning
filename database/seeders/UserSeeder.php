<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        $admin = User::updateOrCreate(
            ['email' => 'edyatthoillah123@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('123qweasd'),
            ]
        );

        $admin->syncRoles(['admin']);

        // INSTRUKTOR
        $instruktor = User::updateOrCreate(
            ['email' => 'lkpunsada@gmail.com'],
            [
                'name' => 'Instruktor',
                'password' => Hash::make('123qweasd'),
            ]
        );

        $instruktor->syncRoles(['instruktor']);

        // STUDENT
        $student = User::updateOrCreate(
            ['email' => 'atthoillahe@gmail.com'],
            [
                'name' => 'Student',
                'password' => Hash::make('123qweasd'),
            ]
        );

        $student->syncRoles(['student']);
    }
}
