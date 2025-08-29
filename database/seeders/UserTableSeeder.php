<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleUser = Role::where('name', 'user')->first();
        $roleAdmin = Role::where('name', 'admin')->first();
        
        // Usuario regular
        $user = User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => Hash::make('secret'),
            'active' => 1,
        ]);
        $user->roles()->attach($roleUser);

        // Admin Dev
        $user = User::create([
            'name' => 'Admin Dev',
            'email' => 'dev@eagletek.com',
            'password' => Hash::make('secret'),
            'active' => 1,
        ]);
        $user->roles()->attach($roleAdmin);

        // Admin Eagletek
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@eagletek.com',
            'password' => Hash::make('secret'),
            'active' => 1,
        ]);
        $user->roles()->attach($roleAdmin);

        // Admin General
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret'),
            'active' => 1,
        ]);
        $user->roles()->attach($roleAdmin);
    }
}