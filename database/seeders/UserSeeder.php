<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'operator', 'user'] as $role) {
            $user = new User();
            $user->name = ucfirst($role);
            $user->email = "$role@example.com";
            $user->password = Hash::make("{$role}123");
            $user->role = $role;
            $user->save();
        }
    }
}