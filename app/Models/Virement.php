<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Virement extends Model
{
    use HasFactory;

    protected $fillable = [
        'compte_emetteur_id',
        'compte_destinataire_id',
        'montant',
        'motif',
        'statut'    
    ];

    protected $casts = [
        'montant' => 'decimal:2',
    ];

    // Relation avec le compte émetteur
    public function compteEmetteur()
    {
        return $this->belongsTo(Compte::class, 'compte_emetteur_id');
    }

    // Relation avec le compte destinataire
    public function compteDestinataire()
    {
        return $this->belongsTo(Compte::class, 'compte_destinataire_id');
    }

    // Scope pour les virements en attente
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    // Scope pour les virements approuvés
    public function scopeApprouves($query)
    {
        return $query->where('statut', 'approuve');
    }
    // Accesseur pour le statut formaté
public function getStatutFormattedAttribute()
{
    $statuts = [
        'approuve' => 'Approuvé',
        'en_attente' => 'En attente', 
        'rejete' => 'Rejeté'
    ];

    return $statuts[$this->statut] ?? $this->statut;
}

// Accesseur pour l'icône du statut
public function getStatutIconAttribute()
{
     $icons = [
        'approuve' => 'check',
        'en_attente' => 'clock',
        'rejete' => 'times'
    ];

    return $icons[$this->statut] ?? 'question';
}

// Accesseur pour la classe CSS du statut  
public function getStatutClassAttribute()
{
    $classes = [
        'approuve' => 'success',
        'en_attente' => 'warning',
        'rejete' => 'danger'
    ];

    return $classes[$this->statut] ?? 'secondary';
}

public function effectuer(): bool
{
    $emetteur = $this->compteEmetteur;
    $destinataire = $this->compteDestinataire;

    if ($emetteur->solde >= $this->montant) {
        // Retirer le montant du compte émetteur
        $emetteur->solde -= $this->montant;
        $emetteur->save();

        // Ajouter le montant au compte destinataire
        $destinataire->solde += $this->montant;
        $destinataire->save();

        // Mettre à jour le statut du virement
        $this->statut = 'approuve'; // ou 'réussi' si tu préfères
        $this->save();

        return true;
    } else {
        $this->statut = 'rejete';
        $this->save();

        return false;
    }
}
}