<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class JsonController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'json_file' => 'required|file|mimes:json|max:5120',
        ]);

        if (!$request->hasFile('json_file') || !$request->file('json_file')->isValid()) {
            return back()->with('error', 'Fichier JSON invalide ou manquant.');
        }

        $file = $request->file('json_file');
        $fileContent = file_get_contents($file->getRealPath());
        
        // Décoder le JSON
        $data = json_decode($fileContent, true);
        
        // Valider le JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->with('error', 'Fichier JSON invalide : ' . json_last_error_msg());
        }

        // Valider la structure
        if (!$this->validateJsonStructure($data)) {
            return back()->with('error', 'Structure JSON invalide. Format attendu : clients avec nom, prénom et comptes.');
        }

        DB::beginTransaction();
        try {
            $importedClients = [];
            $importedComptes = [];
            $duplicateClients = 0;
            $duplicateComptes = 0;
            $errors = [];
            
            foreach ($data['clients'] as $index => $clientData) {
                try {
                    // Validation des données client
                    if (empty(trim($clientData['nom'] ?? ''))) {
                        throw new \Exception("Client #" . ($index + 1) . ": Nom manquant");
                    }
                    
                    if (empty(trim($clientData['prenom'] ?? ''))) {
                        throw new \Exception("Client #" . ($index + 1) . ": Prénom manquant");
                    }

                    // Vérifier si le client existe déjà
                    $existingClient = DB::table('clients')
                        ->where('nom', trim($clientData['nom']))
                        ->where('prenom', trim($clientData['prenom']))
                        ->first();
                    
                    $clientId = null;
                    
                    if ($existingClient) {
                        $duplicateClients++;
                        $clientId = $existingClient->id;
                        
                        // Mettre à jour l'email si différent
                        if (isset($clientData['email']) && $existingClient->email != trim($clientData['email'])) {
                            DB::table('clients')
                                ->where('id', $existingClient->id)
                                ->update([
                                    'email' => trim($clientData['email']),
                                    'updated_at' => now(),
                                ]);
                        }
                    } else {
                        // Nouveau client
                        $clientId = DB::table('clients')->insertGetId([
                            'nom' => trim($clientData['nom']),
                            'prenom' => trim($clientData['prenom']),
                            'email' => isset($clientData['email']) ? trim($clientData['email']) : null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $importedClients[] = $clientId;
                    }

                    // Traiter les comptes
                    if (isset($clientData['comptes']) && is_array($clientData['comptes'])) {
                        foreach ($clientData['comptes'] as $compteIndex => $compteData) {
                            try {
                                // Validation des données compte
                                if (empty(trim($compteData['rib'] ?? ''))) {
                                    throw new \Exception("Client " . $clientData['nom'] . ": RIB manquant pour le compte #" . ($compteIndex + 1));
                                }

                                // Valider le solde
                                $solde = $compteData['solde'] ?? 0;
                                if (!is_numeric($solde)) {
                                    throw new \Exception("Client " . $clientData['nom'] . ": Solde invalide pour le compte " . $compteData['rib']);
                                }

                                // Vérifier si le compte existe déjà
                                $existingCompte = DB::table('comptes')
                                    ->where('rib', trim($compteData['rib']))
                                    ->first();
                                
                                if ($existingCompte) {
                                    // Compte existe déjà
                                    $duplicateComptes++;
                                    
                                    // Vérifier si le compte appartient au même client
                                    if ($existingCompte->client_id != $clientId) {
                                        throw new \Exception("Le RIB " . $compteData['rib'] . " appartient déjà à un autre client");
                                    }
                                    
                                    // Mettre à jour le solde
                                    DB::table('comptes')
                                        ->where('id', $existingCompte->id)
                                        ->update([
                                            'solde' => (float)$solde,
                                            'updated_at' => now(),
                                        ]);
                                } else {
                                    // Nouveau compte
                                    DB::table('comptes')->insert([
                                        'client_id' => $clientId,
                                        'rib' => trim($compteData['rib']),
                                        'solde' => (float)$solde,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                    $importedComptes[] = trim($compteData['rib']);
                                }
                            } catch (\Exception $e) {
                                $errors[] = $e->getMessage();
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }

            // Si des erreurs sont survenues
            if (!empty($errors)) {
                throw new \Exception("Des erreurs sont survenues : " . implode(" | ", array_slice($errors, 0, 5)));
            }

            DB::commit();
            
            // Message de succès
            $message = 'Import JSON réussi ! ';
            $message .= count($importedClients) . ' nouveau(x) client(s). ';
            $message .= count($importedComptes) . ' nouveau(x) compte(s). ';
            
            if ($duplicateClients > 0) {
                $message .= $duplicateClients . ' client(s) existant(s). ';
            }
            if ($duplicateComptes > 0) {
                $message .= $duplicateComptes . ' compte(s) existant(s). ';
            }
            
            // Sauvegarder le fichier
            if (!Storage::exists('uploads/json')) {
                Storage::makeDirectory('uploads/json');
            }
            
            $fileName = 'json_import_' . time() . '_' . Str::random(10) . '.json';
            Storage::put('uploads/json/' . $fileName, json_encode($data, JSON_PRETTY_PRINT));
            
            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de l\'import JSON : ' . $e->getMessage());
        }
    }

    /**
     * Valider la structure du JSON
     */
    private function validateJsonStructure($data)
    {
        // Vérifier la structure de base
        if (!isset($data['clients']) || !is_array($data['clients'])) {
            return false;
        }
        
        // Vérifier chaque client
        foreach ($data['clients'] as $client) {
            if (!isset($client['nom']) || !isset($client['prenom'])) {
                return false;
            }
            
            // Si des comptes sont présents, vérifier leur structure
            if (isset($client['comptes']) && is_array($client['comptes'])) {
                foreach ($client['comptes'] as $compte) {
                    if (!isset($compte['rib']) || !isset($compte['solde'])) {
                        return false;
                    }
                }
            }
        }
        
        return true;
    }

    /**
     * Afficher un fichier JSON importé
     */
    public function showJson(Request $request)
    {
        $requestedFile = $request->input('file');
        
        if ($requestedFile) {
            $filePath = 'uploads/json/' . $requestedFile;
            if (!Storage::exists($filePath)) {
                return back()->with('error', 'Fichier JSON spécifié non trouvé.');
            }
            $jsonContent = Storage::get($filePath);
            $fileName = $requestedFile;
        } else {
            // Chercher le dernier fichier JSON importé
            $files = Storage::files('uploads/json');
            
            if (empty($files)) {
                return back()->with('error', 'Aucun fichier JSON importé trouvé.');
            }
            
            // Trier par date de modification
            usort($files, function($a, $b) {
                return Storage::lastModified($b) - Storage::lastModified($a);
            });
            
            $latestFile = $files[0];
            $jsonContent = Storage::get($latestFile);
            $fileName = basename($latestFile);
        }
        
        // Formater le JSON pour l'affichage
        $formattedJson = json_encode(json_decode($jsonContent), JSON_PRETTY_PRINT);
        
        return response($formattedJson, 200)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', 'inline; filename="' . $fileName . '"');
    }

    /**
     * Valider un JSON sans l'importer
     */
    public function validateJson(Request $request)
    {
        $request->validate([
            'json_file' => 'required|file|mimes:json|max:5120',
        ]);

        $file = $request->file('json_file');
        $fileContent = file_get_contents($file->getRealPath());
        
        // Décoder le JSON
        $data = json_decode($fileContent, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->with('error', 'JSON invalide : ' . json_last_error_msg());
        }

        // Valider la structure
        if (!$this->validateJsonStructure($data)) {
            return back()->with('error', 'Structure JSON invalide. Format attendu : { "clients": [ { "nom": "...", "prenom": "...", "comptes": [ { "rib": "...", "solde": ... } ] } ] }');
        }

        // Compter les éléments
        $clientCount = count($data['clients']);
        $compteCount = 0;
        
        foreach ($data['clients'] as $client) {
            if (isset($client['comptes'])) {
                $compteCount += count($client['comptes']);
            }
        }
        
        $message = "JSON valide !<br>";
        $message .= "Statistiques :<br>";
        $message .= "- " . $clientCount . " client(s)<br>";
        $message .= "- " . $compteCount . " compte(s)<br>";
        
  
        if ($clientCount > 0) {
            $firstClient = $data['clients'][0];
            $message .= "<br>📋 Exemple (premier client) :<br>";
            $message .= "- Nom : " . $firstClient['nom'] . "<br>";
            $message .= "- Prénom : " . $firstClient['prenom'] . "<br>";
            
            if (isset($firstClient['email'])) {
                $message .= "- Email : " . $firstClient['email'] . "<br>";
            }
            
            if (isset($firstClient['comptes']) && count($firstClient['comptes']) > 0) {
                $message .= "- Comptes : " . count($firstClient['comptes']) . "<br>";
            }
        }
        
        return back()->with('success', $message);
    }
}