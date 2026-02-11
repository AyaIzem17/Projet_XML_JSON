<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Compte;
use App\Models\Virement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Statistiques réelles
            $stats = [
                'clients_actifs' => Client::count(),
                'comptes_ouverts' => Compte::count(),
                'virements_aujourdhui' => Virement::whereDate('created_at', today())->count(),
                'virements_en_attente' => Virement::where('statut', 'en_attente')->count(),
                
                // Pourcentages de croissance
                'croissance_clients' => $this->getCroissanceMensuelle(Client::class),
                'croissance_comptes' => $this->getCroissanceMensuelle(Compte::class),
                'croissance_virements' => $this->getCroissanceQuotidienne(),
            ];

            // Activité récente - avec les bonnes relations
            $activite_recente = Virement::with(['compteEmetteur', 'compteDestinataire'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return view('dashboard', compact('stats', 'activite_recente'));

        } catch (\Exception $e) {
            // En cas d'erreur, retourner des valeurs par défaut
            $stats = [
                'clients_actifs' => 0,
                'comptes_ouverts' => 0,
                'virements_aujourdhui' => 0,
                'virements_en_attente' => 0,
                'croissance_clients' => 0,
                'croissance_comptes' => 0,
                'croissance_virements' => 0,
            ];

            $activite_recente = collect();

            return view('dashboard', compact('stats', 'activite_recente'));
        }
    }

    private function getCroissanceMensuelle($model)
    {
        try {
            $maintenant = now();
            $mois_precedent = now()->subMonth();
            
            $count_actuel = $model::whereYear('created_at', $maintenant->year)
                ->whereMonth('created_at', $maintenant->month)
                ->count();
                
            $count_precedent = $model::whereYear('created_at', $mois_precedent->year)
                ->whereMonth('created_at', $mois_precedent->month)
                ->count();
                
            if ($count_precedent > 0) {
                return round((($count_actuel - $count_precedent) / $count_precedent) * 100, 1);
            }
            
            return $count_actuel > 0 ? 100 : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getCroissanceQuotidienne()
    {
        try {
            $aujourdhui = Virement::whereDate('created_at', today())->count();
            $hier = Virement::whereDate('created_at', today()->subDay())->count();
            
            if ($hier > 0) {
                return round((($aujourdhui - $hier) / $hier) * 100, 1);
            }
            
            return $aujourdhui > 0 ? 100 : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}