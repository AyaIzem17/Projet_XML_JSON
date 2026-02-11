<?php

namespace Database\Seeders;

use App\Models\Compte;
use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompteSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();

        foreach ($clients as $client) {
            // Chaque client a 1-2 comptes
            $nombreComptes = rand(1, 2);
            
            for ($i = 0; $i < $nombreComptes; $i++) {
                Compte::create([
                    'rib' => Compte::generateRIB(),
                    'solde' => rand(100, 10000),
                    'client_id' => $client->id,
                ]);
            }
        }
    }
}