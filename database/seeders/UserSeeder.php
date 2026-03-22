<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
    User::create([
        'name' => 'HR One',
        'email' => 'hr1@test.com',
        'password' => Hash::make('password')
    ]);

    User::create([
        'name' => 'HR Two',
        'email' => 'hr2@test.com',
        'password' => Hash::make('password')
    ]);
      User::create([
        'name' => 'HR three',
        'email' => 'hr3@test.com',
        'password' => Hash::make('password')
    ]);

    User::create([
        'name' => 'HR four',
        'email' => 'hr4@test.com',
        'password' => Hash::make('password')
    ]);
      User::create([
        'name' => 'HR five',
        'email' => 'hr5@test.com',
        'password' => Hash::make('password')
    ]);

    User::create([
        'name' => 'HR six',
        'email' => 'hr6@test.com',
        'password' => Hash::make('password')
    ]);
    }
}
