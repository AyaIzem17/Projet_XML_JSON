<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Client;
use Illuminate\Http\Request;

class CompteController extends Controller
{
    /**
     * Affiche la liste des comptes
     */
    public function index()
    {
        $comptes = Compte::with('client')->latest()->get();
        return view('comptes.index', compact('comptes'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        $clients = Client::all();
        return view('comptes.create', compact('clients'));
    }

    /**
     * Stocke un nouveau compte
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'solde_initial' => 'nullable|numeric|min:0',
        ]);

        $compte = Compte::create([
            'rib' => Compte::generateRIB(),
            'solde' => $validated['solde_initial'] ?? 0,
            'client_id' => $validated['client_id'],
        ]);

        return redirect()->route('comptes.index')
            ->with('success', 'Compte créé avec succès ! RIB: ' . $compte->rib);
    }

    /**
     * Affiche les détails d'un compte
     */
    public function show(Compte $compte)
    {
        $compte->load('client');
        return view('comptes.show', compact('compte'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Compte $compte)
    {
        $clients = Client::all();
        return view('comptes.edit', compact('compte', 'clients'));
    }

    /**
     * Met à jour un compte
     */
    public function update(Request $request, Compte $compte)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'solde' => 'required|numeric|min:0',
        ]);

        $compte->update($validated);

        return redirect()->route('comptes.index')
            ->with('success', 'Compte modifié avec succès !');
    }

    /**
     * Supprime un compte
     */
    public function destroy(Compte $compte)
    {
        // Vérifier que le solde est à 0 avant suppression
        if ($compte->solde > 0) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer un compte avec un solde positif.');
        }

        $compte->delete();

        return redirect()->route('comptes.index')
            ->with('success', 'Compte supprimé avec succès !');
    }
}