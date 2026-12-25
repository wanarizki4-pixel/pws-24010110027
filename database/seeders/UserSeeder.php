<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
            ]
        );
        $admin->role = 'admin';
        $admin->save();

        $operator = User::updateOrCreate(
            ['email' => 'operator@example.com'],
            [
                'name' => 'Operator',
                'password' => Hash::make('operator123'),
            ]
        );
        $operator->role = 'operator';
        $operator->save();

        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Mahasiswa',
                'password' => Hash::make('user123'),
            ]
        );
        $user->role = 'user';
        $user->save();
    }
}
