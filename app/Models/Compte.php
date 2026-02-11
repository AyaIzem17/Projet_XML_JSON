<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compte extends Model
{
    use HasFactory;

    protected $fillable = [
        'rib',
        'solde',
        'client_id'
    ];

    protected $casts = [
        'solde' => 'decimal:2',
    ];

    /**
     * Relation: Un compte appartient à un client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Générer un RIB automatiquement
     */
    public static function generateRIB()
    {
        do {
            $rib = 'FR76' . rand(1000, 9999) . rand(1000, 9999) . rand(1000, 9999) . rand(1000, 9999) . rand(100, 999);
        } while (self::where('rib', $rib)->exists());

        return $rib;
    }
}