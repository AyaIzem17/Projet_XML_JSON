<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_virement_columns_to_virements_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVirementColumnsToVirementsTable extends Migration
{
    public function up()
    {
        Schema::table('virements', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            $table->foreignId('compte_emetteur_id')->after('id');
            $table->foreignId('compte_destinataire_id')->after('compte_emetteur_id');
            $table->decimal('montant', 15, 2)->after('compte_destinataire_id');
            $table->string('motif')->nullable()->after('montant');
            $table->enum('statut', ['en_attente', 'approuve', 'rejete'])->default('en_attente')->after('motif');
            
            // Ajouter les contraintes de clé étrangère
            $table->foreign('compte_emetteur_id')
                  ->references('id')
                  ->on('comptes')
                  ->onDelete('cascade');
                  
            $table->foreign('compte_destinataire_id')
                  ->references('id')
                  ->on('comptes')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('virements', function (Blueprint $table) {
            // Supprimer les contraintes de clé étrangère d'abord
            $table->dropForeign(['compte_emetteur_id']);
            $table->dropForeign(['compte_destinataire_id']);
            
            // Supprimer les colonnes
            $table->dropColumn([
                'compte_emetteur_id',
                'compte_destinataire_id',
                'montant',
                'motif',
                'statut'
            ]);
        });
    }
}