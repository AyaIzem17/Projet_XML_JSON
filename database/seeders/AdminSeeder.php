<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si l'admin existe déjà
        if (!Admin::where('email', 'mariam@gmail.com')->exists()) {
            Admin::create([
                'name' => 'Administrateur 1',
                'email' => 'mariam@gmail.com',
                'password' => Hash::make('mariam'),
            ]);
        }

        if (!Admin::where('email', 'aya@gmail.com')->exists()) {
            Admin::create([
                'name' => 'Administrateur 2',
                'email' => 'aya@gmail.com',
                'password' => Hash::make('aya'),
            ]);
            
            $this->command->info('✅ Admin créé avec succès !');
           
        } else {
            $this->command->info('ℹ️  Admin existe déjà.');
        }
    }
}