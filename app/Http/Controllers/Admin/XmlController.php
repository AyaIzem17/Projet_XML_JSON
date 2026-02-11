<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class XmlController extends Controller
{
    public function index()
    {
        // Ajout de statistiques pour la vue
        $stats = $this->getImportStats();
        return view('admin.xml.index', compact('stats'));
    }

    public function import(Request $request)
{
    libxml_use_internal_errors(true);
    libxml_clear_errors();

    $request->validate([
        'xml_file' => 'required|file|mimes:xml|max:5120',
    ]);

    if (!$request->hasFile('xml_file') || !$request->file('xml_file')->isValid()) {
        return back()->with('error', 'Fichier XML invalide ou manquant.');
    }

    // Lire le contenu directement depuis le fichier uploadé
    $file = $request->file('xml_file');
    $fileContent = file_get_contents($file->getRealPath()); // Utiliser getRealPath()
    $fileHash = md5($fileContent);
    
    // Créer le répertoire s'il n'existe pas
    if (!Storage::exists('uploads/xml')) {
        Storage::makeDirectory('uploads/xml');
    }

    // Sauvegarder avec un nom unique
    $fileName = 'xml_import_' . time() . '_' . Str::random(10) . '.xml';
    $path = $file->storeAs('uploads/xml', $fileName);
    
    $xsdPath = storage_path('app/xsd/banque.xsd');

    if (!file_exists($xsdPath)) {
        Storage::delete($path);
        return back()->with('error', 'Fichier XSD introuvable. Placez-le dans storage/app/xsd/banque.xsd');
    }

    // Validation 1: Chargement XML
    $dom = new \DOMDocument();
    
    // Méthode recommandée: Charger depuis le contenu en mémoire
    if (!$dom->loadXML($fileContent)) {
        $errors = libxml_get_errors();
        libxml_clear_errors();
        Storage::delete($path);
        
        $message = "Impossible de charger le XML : ";
        foreach ($errors as $error) {
            $message .= trim($error->message) . " | ";
        }
        
        return back()->with('error', $message);
    }

    // Validation 2: Validation XSD
    if (!$dom->schemaValidate($xsdPath)) {
        $errors = libxml_get_errors();
        libxml_clear_errors();
        Storage::delete($path);
        
        $message = "XML non conforme au XSD : ";
        foreach ($errors as $error) {
            $message .= trim($error->message) . " | ";
        }
        
        return back()->with('error', $message);
    }

    // Validation 3: Parsing SimpleXML
    $xml = simplexml_load_string($fileContent);
    if ($xml === false) {
        Storage::delete($path);
        return back()->with('error', 'Erreur lors du parsing du fichier XML.');
    }

    DB::beginTransaction();
    try {
        // Vérifier la structure du XML avant toute insertion
        if (!isset($xml->clients) || !isset($xml->clients->client)) {
            throw new \Exception('Structure XML invalide : section clients manquante.');
        }

        $importedClients = [];
        $importedComptes = [];
        $duplicateClients = 0;
        $duplicateComptes = 0;
        $errors = [];
        
        foreach ($xml->clients->client as $index => $clientXml) {
            try {
                // Validation des données client
                if (empty(trim((string)$clientXml->nom))) {
                    throw new \Exception("Client #" . ($index + 1) . ": Nom manquant");
                }
                
                if (empty(trim((string)$clientXml->prenom))) {
                    throw new \Exception("Client #" . ($index + 1) . ": Prénom manquant");
                }

                // Vérifier si le client existe déjà
                $existingClient = DB::table('clients')
                    ->where('nom', trim((string)$clientXml->nom))
                    ->where('prenom', trim((string)$clientXml->prenom))
                    ->first();
                
                $clientId = null;
                
                if ($existingClient) {
                    $duplicateClients++;
                    $clientId = $existingClient->id;
                } else {
                    $clientId = DB::table('clients')->insertGetId([
                        'nom' => trim((string)$clientXml->nom),
                        'prenom' => trim((string)$clientXml->prenom),
                        'email' => isset($clientXml->email) ? trim((string)$clientXml->email) : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $importedClients[] = $clientId;
                }

                // Traiter les comptes
                if (isset($clientXml->comptes->compte) && count($clientXml->comptes->compte) > 0) {
                    foreach ($clientXml->comptes->compte as $compteXml) {
                        try {
                            if (empty(trim((string)$compteXml->rib))) {
                                throw new \Exception("RIB manquant pour le client " . (string)$clientXml->nom);
                            }

                            // Vérifier si le compte existe déjà
                            $existingCompte = DB::table('comptes')
                                ->where('rib', trim((string)$compteXml->rib))
                                ->first();
                            
                            if ($existingCompte) {
                                $duplicateComptes++;
                            } else {
                                DB::table('comptes')->insert([
                                    'client_id' => $clientId,
                                    'rib' => trim((string)$compteXml->rib),
                                    'solde' => (float)$compteXml->solde,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                                $importedComptes[] = trim((string)$compteXml->rib);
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

        if (!empty($errors)) {
            throw new \Exception("Erreurs détectées : " . implode(" | ", array_slice($errors, 0, 3)));
        }

        DB::commit();
        
        $message = 'Import réussi ! ';
        $message .= count($importedClients) . ' nouveau(x) client(s). ';
        $message .= count($importedComptes) . ' nouveau(x) compte(s). ';
        
        if ($duplicateClients > 0) {
            $message .= $duplicateClients . ' client(s) existant(s). ';
        }
        if ($duplicateComptes > 0) {
            $message .= $duplicateComptes . ' compte(s) existant(s). ';
        }
        
        return back()->with('success', $message);
        
    } catch (\Exception $e) {
        DB::rollBack();
        Storage::delete($path);
        return back()->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
    }
}

    public function validateXml(Request $request)
{
    $request->validate([
        'xml_file' => 'required|file|mimes:xml|max:5120',
    ]);

    $file = $request->file('xml_file');
    
    // Lire le contenu directement
    $fileContent = file_get_contents($file->getRealPath());
    $xsdPath = storage_path('app/xsd/banque.xsd');

    if (!file_exists($xsdPath)) {
        return back()->with('error', 'Fichier XSD introuvable. Placez-le dans storage/app/xsd/banque.xsd');
    }

    libxml_use_internal_errors(true);
    $dom = new \DOMDocument();

    // Charger depuis le contenu
    if (!$dom->loadXML($fileContent)) {
        $errors = libxml_get_errors();
        libxml_clear_errors();
        
        $message = "Erreur de chargement du XML : ";
        foreach ($errors as $error) {
            $message .= trim($error->message) . " | ";
        }
        return back()->with('error', $message);
    }

    if (!$dom->schemaValidate($xsdPath)) {
        $errors = libxml_get_errors();
        libxml_clear_errors();
        
        $message = "XML non conforme au XSD : ";
        foreach ($errors as $error) {
            $message .= trim($error->message) . " | ";
        }
        return back()->with('error', $message);
    }

    // Validation supplémentaire
    $xml = simplexml_load_string($fileContent);
    if ($xml === false) {
        return back()->with('error', 'Erreur lors du parsing du fichier XML.');
    }

    $validationMessages = [];
    
    if (isset($xml->clients) && isset($xml->clients->client)) {
        $clientCount = count($xml->clients->client);
        $validationMessages[] = "✅ Structure valide : $clientCount client(s) trouvé(s)";
    } else {
        $validationMessages[] = "❌ Structure invalide : élément 'clients' ou 'client' manquant";
    }

    $validationSummary = implode('<br>', $validationMessages);
    
    return back()->with('success', 'Le fichier XML est valide et conforme au XSD.<br><br>' . $validationSummary);
}
    public function showXml(Request $request)
    {
        // Chercher un fichier spécifique ou le dernier
        $requestedFile = $request->input('file');
        
        if ($requestedFile) {
            $filePath = 'uploads/xml/' . $requestedFile;
            if (!Storage::exists($filePath)) {
                return back()->with('error', 'Fichier spécifié non trouvé.');
            }
            $xmlContent = Storage::get($filePath);
            $fileName = $requestedFile;
        } else {
            // Chercher le dernier fichier XML importé
            $files = Storage::files('uploads/xml');
            
            if (empty($files)) {
                return back()->with('error', 'Aucun fichier XML importé trouvé.');
            }
            
            // Trier par date de modification (le plus récent d'abord)
            usort($files, function($a, $b) {
                return Storage::lastModified($b) - Storage::lastModified($a);
            });
            
            $latestFile = $files[0];
            $xmlContent = Storage::get($latestFile);
            $fileName = basename($latestFile);
        }
        
        // Formater le XML 
        $dom = new \DOMDocument();
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($xmlContent);
        $formattedXml = $dom->saveXML();
        
        return response($formattedXml, 200)
            ->header('Content-Type', 'text/xml')
            ->header('Content-Disposition', 'inline; filename="' . $fileName . '"');
    }

    public function showImports()
    {
        $useImportLogs = $this->tableExists('import_logs');
        
        if ($useImportLogs) {
            $imports = DB::table('import_logs')
                ->leftJoin('users', 'import_logs.user_id', '=', 'users.id')
                ->select('import_logs.*', 'users.name as user_name')
                ->orderBy('created_at', 'desc')
                ->limit(50)
                ->get();
                
            $files = Storage::files('uploads/xml');
            $fileCount = count($files);
            
            return view('admin.xml.imports', compact('imports', 'fileCount'));
        } else {
            
            $files = Storage::files('uploads/xml');
            $imports = [];
            
            foreach ($files as $file) {
                $imports[] = [
                    'file_name' => basename($file),
                    'size' => Storage::size($file),
                    'last_modified' => Storage::lastModified($file),
                    'created_at' => date('Y-m-d H:i:s', Storage::lastModified($file)),
                    'status' => 'success',
                    'message' => 'Fichier importé',
                ];
            }
            
            // Trier par date décroissante
            usort($imports, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            
            $fileCount = count($files);
            
            return view('admin.xml.imports', compact('imports', 'fileCount'));
        }
    }

    public function deleteImport(Request $request, $id)
    {
        try {
            $useImportLogs = $this->tableExists('import_logs');
            
            if ($useImportLogs) {
                $import = DB::table('import_logs')->find($id);
                
                if (!$import) {
                    return back()->with('error', 'Import non trouvé.');
                }
                
            
                DB::table('import_logs')->where('id', $id)->delete();
                
                return back()->with('success', 'Log d\'import supprimé avec succès.');
            } else {
                return back()->with('error', 'La table import_logs n\'existe pas.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    public function clearHistory(Request $request)
    {
        try {
            $useImportLogs = $this->tableExists('import_logs');
            
            if ($useImportLogs) {
                // Supprimer les logs de plus de 30 jours
                $deleted = DB::table('import_logs')
                    ->where('created_at', '<', now()->subDays(30))
                    ->delete();
                    
                return back()->with('success', $deleted . ' anciens logs d\'import supprimés.');
            } else {
                return back()->with('warning', 'La table import_logs n\'existe pas.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du nettoyage : ' . $e->getMessage());
        }
    }

    /**
     * Vérifie si une table existe dans la base de données
     */
    private function tableExists($tableName)
    {
        try {
            return DB::getSchemaBuilder()->hasTable($tableName);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Récupère les statistiques d'import
     */
    private function getImportStats()
    {
        $stats = [
            'total_files' => 0,
            'success_imports' => 0,
            'failed_imports' => 0,
            'today_imports' => 0,
        ];
        
        // Compter les fichiers
        if (Storage::exists('uploads/xml')) {
            $files = Storage::files('uploads/xml');
            $stats['total_files'] = count($files);
        }
        
        // Utiliser import_logs si disponible
        if ($this->tableExists('import_logs')) {
            $stats['success_imports'] = DB::table('import_logs')
                ->where('status', 'success')
                ->count();
                
            $stats['failed_imports'] = DB::table('import_logs')
                ->where('status', 'error')
                ->count();
                
            $stats['today_imports'] = DB::table('import_logs')
                ->whereDate('created_at', Carbon::today())
                ->count();
        }
        
        return $stats;
    }
}