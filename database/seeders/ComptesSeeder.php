<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Compte;

class ComptesSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();

        foreach ($clients as $client) {
            // Chaque client a 1-2 comptes
            $nombreComptes = rand(1, 2);
            
            for ($i = 0; $i < $nombreComptes; $i++) {
                Compte::create([
                    'rib' => 'RIB' . rand(100000, 999999), // ou Compte::generateRIB() si la méthode existe
                    'solde' => rand(100, 10000),
                    'client_id' => $client->id,
                ]);
            }
        }
    }
}
