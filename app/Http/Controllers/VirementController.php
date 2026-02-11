<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use Illuminate\Http\Request;
use App\Models\Virement;
use Illuminate\Support\Facades\DB;

class VirementController extends Controller
{
    public function index()
    {
        $virements = Virement::latest()->paginate(10);
        return view('virements.index', compact('virements'));
    }

    public function create()
    {
        $comptes = Compte::all();
        return view('virements.create', compact('comptes'));
    }

    // <- Ajoute cette méthode
    public function effectuerVirement(Request $request)
    {
        $request->validate([
            'compte_emetteur_id' => 'required|exists:comptes,id',
            'compte_destinataire_id' => 'required|exists:comptes,id|different:compte_emetteur_id',
            'montant' => 'required|numeric|min:1',
            'motif' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $emetteur = Compte::lockForUpdate()->findOrFail($request->compte_emetteur_id);
            $destinataire = Compte::lockForUpdate()->findOrFail($request->compte_destinataire_id);

            if ($emetteur->solde < $request->montant) {
                throw new \Exception('Solde insuffisant');
            }

            $emetteur->decrement('solde', $request->montant);
            $destinataire->increment('solde', $request->montant);

            Virement::create([
                'compte_emetteur_id' => $emetteur->id,
                'compte_destinataire_id' => $destinataire->id,
                'montant' => $request->montant,
                'motif' => $request->motif,
                'statut' => 'réussi', 
            ]);

        });

        return redirect()->route('virements.index')
                         ->with('success', 'Virement effectué avec succès');
    }
    public function show($id)
    {
        $virement = Virement::findOrFail($id);
        return view('virements.show', compact('virement'));
    }

}
