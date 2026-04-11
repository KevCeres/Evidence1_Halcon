<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
   public function run(): void
{
    DB::table('roles')->insert([
        ['role_name' => 'Admin'],
        ['role_name' => 'Sales'],
        ['role_name' => 'Purchasing'],
        ['role_name' => 'Warehouse'],
        ['role_name' => 'Delivery'],
    ]);
}
}
