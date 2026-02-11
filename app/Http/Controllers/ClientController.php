<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Affiche la liste des clients
     */
    public function index()
    {
        $clients = Client::latest()->get();
        return view('clients.index', compact('clients'));
        
        // Clients triés par nom (ordre alphabétique)
        $clients = Client::orderBy('nom')->get();
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Stocke un nouveau client
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'nullable|string|max:20',
        ]);

        Client::create($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client créé avec succès !');
    }

    /**
     * Affiche les détails d'un client
     */
    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * Met à jour un client
     */
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'telephone' => 'nullable|string|max:20',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client modifié avec succès !');
    }

    /**
     * Supprime un client
     */
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès !');
    }

  
public function comptes(Client $client)
{
    // Charger le client avec ses comptes (eager loading)
    $client->load('comptes');
    
    // Ou en une seule requête
    // $clientWithComptes = Client::with('comptes')->find($client->id);
    
    return view('clients.comptes', compact('client'));
}
/**
 * Récupère les comptes d'un client spécifique
 */
public function parClient(Client $client)
{
    // Méthode 1: Via la relation
    $comptes = $client->comptes;
    
    // Méthode 2: Via query avec condition
    $comptes = Compte::where('client_id', $client->id)->get();
    
    // Méthode 3: Avec tri par solde
    $comptes = $client->comptes()->orderBy('solde', 'desc')->get();
    
    return view('comptes.par-client', compact('comptes', 'client'));
}
/**
 * Relation: Virements émis depuis ce compte
 */
public function virementsEmis()
{
    return $this->hasMany(Virement::class, 'compte_emetteur_id');
}

/**
 * Relation: Virements reçus sur ce compte
 */
public function virementsRecus()
{
    return $this->hasMany(Virement::class, 'compte_destinataire_id');
}

/**
 * Tous les virements liés à ce compte
 */
public function virements()
{
    return $this->virementsEmis->merge($this->virementsRecus);
}

/**
 * Vérifier si le compte peut émettre un virement
 */
public function peutEmettreVirement($montant)
{
    return $this->solde >= $montant;
}
}