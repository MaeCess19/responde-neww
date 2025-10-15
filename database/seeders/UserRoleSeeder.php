<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@responde.com'],
            [
                'name' => 'System Administrator',
                'username' => 'admin',
                'email' => 'admin@responde.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Create Responder User
        User::updateOrCreate(
            ['email' => 'responder@responde.com'],
            [
                'name' => 'Emergency Responder',
                'username' => 'responder',
                'email' => 'responder@responde.com',
                'password' => Hash::make('responder123'),
                'role' => 'responder',
            ]
        );

        // Create Regular User
        User::updateOrCreate(
            ['email' => 'user@responde.com'],
            [
                'name' => 'Regular User',
                'username' => 'user',
                'email' => 'user@responde.com',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        // Create Additional Test Users
        User::updateOrCreate(
            ['email' => 'john.doe@example.com'],
            [
                'name' => 'John Doe',
                'username' => 'johndoe',
                'email' => 'john.doe@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'sarah.responder@example.com'],
            [
                'name' => 'Sarah Johnson',
                'username' => 'sarah_responder',
                'email' => 'sarah.responder@example.com',
                'password' => Hash::make('responder456'),
                'role' => 'responder',
            ]
        );
    }
}