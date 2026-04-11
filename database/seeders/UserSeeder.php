<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
{
    DB::table('users')->insert([
        'name' => 'Admin User',
        'email' => 'admin@halcon.com',
        'password' => bcrypt('admin123'), 
        'id_role' => 1,
    ]);
}
}
