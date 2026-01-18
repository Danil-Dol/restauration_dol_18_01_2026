<?php

namespace Database\Seeders;

use App\Models\Furniture;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Furniture::create(['title' => 'табурет', 'price' =>500]);
        Furniture::create(['title' => 'стул', 'price' =>1500]);
        Furniture::create(['title' => 'кресло', 'price' =>3000]);
        Furniture::create(['title' => 'диван', 'price' =>10000]);
        // User::factory(10)->create();

        User::create([
            'firstname' => 'Admin',
            'middlename' => 'Admin',
            'lastname' => 'Admin',
            'email' => 'admin@example.com',
            'login' => 'admin',
            'password' => Hash::make('admin2025'),
            'tel' => '+7 (800) 555-35-35',
            'role' => 'admin',
        ]);
    }
}
