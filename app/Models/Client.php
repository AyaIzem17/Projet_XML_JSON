<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom', 
        'email',
        'telephone'
    ];

    /**
     * Accesseur pour le nom complet
     */
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    /**
     * Scope pour rechercher un client
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
    }
    /**
 * Relation: Un client peut avoir plusieurs comptes
 */
public function comptes()
{
    return $this->hasMany(Compte::class);
}

/**
 * Accesseur pour le solde total du client
 */
public function getSoldeTotalAttribute()
{
    return $this->comptes->sum('solde');
}
}