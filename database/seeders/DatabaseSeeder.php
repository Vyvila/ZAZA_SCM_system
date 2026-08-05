<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            'Admin',
            'Warehouse Staff',
            'Procurement & Finance Officer',
            'Supplier'
        ];

        $roleModels = [];
        foreach ($roles as $role) {
            $roleModels[$role] = Role::create(['role_name' => $role]);
        }

        $usersData = [
            [
                'name' => 'Admin User',
                'email' => 'admin@zaza.com',
                'password' => Hash::make('password'),
                'role_id' => $roleModels['Admin']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Warehouse User',
                'email' => 'warehouse@zaza.com',
                'password' => Hash::make('password'),
                'role_id' => $roleModels['Warehouse Staff']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Procurement User',
                'email' => 'procurement@zaza.com',
                'password' => Hash::make('password'),
                'role_id' => $roleModels['Procurement & Finance Officer']->role_id,
                'status' => 'Active',
            ],
            [
                'name' => 'Supplier User',
                'email' => 'supplier@zaza.com',
                'password' => Hash::make('password'),
                'role_id' => $roleModels['Supplier']->role_id,
                'status' => 'Active',
            ],
        ];

        foreach ($usersData as $user) {
            User::create($user);
        }
    }
}
