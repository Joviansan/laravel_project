<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Sitpa',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'), // selalu hash password
            'status' => 'submitted',
            'role_id' => 2, // => 'Admin'
        ]);
    }
}
