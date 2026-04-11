<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    public function run(): void
{
    DB::table('clients')->insert([
        [
            'client_number' => 'CLI-001',
            'name' => 'Logística Global S.A.',
            'phone' => '6141234567',
            'email' => 'contacto@logistica.com',
            'address' => 'Av. Universidad 123, Chihuahua',
            'created_at' => now()
        ],
        [
            'client_number' => 'CLI-002',
            'name' => 'Refaccionaria del Norte',
            'phone' => '6149876543',
            'email' => 'ventas@refnor.com',
            'address' => 'Calle 10ma y Juarez, Chihuahua',
            'created_at' => now()
        ]
    ]);
}
}
