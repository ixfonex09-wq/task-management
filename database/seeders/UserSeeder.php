<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles if they don't exist
        $roles = ['admin', 'manager', 'employee'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Create test users exactly as specified in requirements
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => 'password',
                'role' => 'admin'
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@example.com',
                'password' => 'password',
                'role' => 'manager'
            ],
            [
                'name' => 'Employee User',
                'email' => 'employee@example.com',
                'password' => 'password',
                'role' => 'employee'
            ],
        ];

        foreach ($users as $userData) {
            // Create or update user
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                ]
            );
            
            // Assign role
            $user->syncRoles([$userData['role']]);
            
            $this->command->info("Created user: {$userData['email']} with role: {$userData['role']}");
        }

        $this->command->info('All test users created successfully!');
    }
}