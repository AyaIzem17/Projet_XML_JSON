<?php

namespace Database\Seeders;

use App\Models\Virement;
use App\Models\Compte;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VirementSeeder extends Seeder
{
    public function run(): void
    {
        $comptes = Compte::all();

        foreach ($comptes as $compte) {
            // Chaque compte effectue 1-2 virements
            if ($compte->solde > 100) {
                $nombreVirements = rand(1, 2);
                
                for ($i = 0; $i < $nombreVirements; $i++) {
                    $destinataire = $comptes->where('id', '!=', $compte->id)->random();
                    $montant = rand(10, min($compte->solde - 10, 500));
                    
                    Virement::create([
                        'compte_emetteur_id' => $compte->id,
                        'compte_destinataire_id' => $destinataire->id,
                        'montant' => $montant,
                        'motif' => 'Virement test ' . ($i + 1),
                        'statut' => 'réussi',
                    ]);
                }
            }
        }
    }
}