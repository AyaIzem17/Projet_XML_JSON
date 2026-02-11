<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'nom' => 'Oulhou',
                'prenom' => 'Mariam',
                'email' => 'mariam@email.com',
                'telephone' => '01 23 45 67 89',
            ],
            [
                'nom' => 'Kessia',
                'prenom' => 'Majdouline', 
                'email' => 'majdoulin@email.com',
                'telephone' => '06 12 34 56 78',
            ],
            [
                'nom' => 'El biyaali',
                'prenom' => 'Fatima ',
                'email' => 'fatima@email.com',
                'telephone' => null,
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}