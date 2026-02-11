@extends('layouts.app')

@section('content')
<div class="container mt-5">
    
    <h1 class="mb-4 text-center">
        <i class="fas fa-file-import me-2 text-primary"></i>
        Module d'Importation XML / JSON
    </h1>

    <p class="text-center text-muted mb-4">
        Importez et validez vos fichiers de données bancaires
    </p>

    {{-- Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- NE PAS ajouter session('warning') ici si elle n'existe pas --}}

    <div class="row">
        {{-- Carte XML --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-code me-2"></i> Importation XML
                    </h5>
                </div>
                <div class="card-body">
                    {{-- Formulaire d'import XML --}}
                    <form action="{{ route('xml.import') }}" method="POST" enctype="multipart/form-data" id="xmlImportForm">
                        @csrf
                        <div class="mb-3">
                            <label for="xml_file" class="form-label fw-bold">
                                <i class="fas fa-upload me-1"></i> Sélectionner un fichier XML
                            </label>
                            <input type="file" 
                                   class="form-control @error('xml_file') is-invalid @enderror" 
                                   id="xml_file" 
                                   name="xml_file" 
                                   accept=".xml" 
                                   required>
                            @error('xml_file')
                                <div class="invalid-feedback">
                                    <i class="fas fa-times-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-database me-2"></i> Importer dans la base
                            </button>
                        </div>
                    </form>

                    {{-- Validation séparée --}}
                    <div class="mt-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-search me-1"></i> Validation
                        </h6>
                        <form action="{{ route('xml.validate') }}" method="POST" enctype="multipart/form-data" id="xmlValidateForm">
                            @csrf
                            <div class="mb-3">
                                <label for="validation_xml_file" class="form-label">
                                    Valider un XML sans importer
                                </label>
                                <input type="file" 
                                       class="form-control" 
                                       id="validation_xml_file" 
                                       name="xml_file" 
                                       accept=".xml" 
                                       required>
                            </div>
                            <button type="submit" class="btn btn-outline-warning w-100">
                                <i class="fas fa-check-circle me-2"></i> Valider avec XSD
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('xml.show') }}" class="btn btn-outline-info">
                        <i class="fas fa-file-code me-2"></i> Afficher dernier XML importé
                    </a>
                </div>
            </div>
        </div>

        {{-- Carte JSON --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i> Importation JSON
                    </h5>
                </div>
                <div class="card-body">
                    {{-- Formulaire d'import JSON --}}
                    <form action="{{ route('json.import') }}" method="POST" enctype="multipart/form-data" id="jsonImportForm">
                        @csrf
                        <div class="mb-3">
                            <label for="json_file" class="form-label fw-bold">
                                <i class="fas fa-upload me-1"></i> Sélectionner un fichier JSON
                            </label>
                            <input type="file" 
                                   class="form-control @error('json_file') is-invalid @enderror" 
                                   id="json_file" 
                                   name="json_file" 
                                   accept=".json" 
                                   required>
                            @error('json_file')
                                <div class="invalid-feedback">
                                    <i class="fas fa-times-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-database me-2"></i> Importer JSON
                            </button>
                        </div>
                        
                    </form>

                    {{-- Section de visualisation --}}
                    <div class="mt-4">
                        <h6 class="border-bottom pb-2">
                            <i class="fas fa-eye me-1"></i> Visualisation
                        </h6>
                        
                    </div>
                    <div class="card-footer bg-transparent">
                    <a href="{{ route('xml.imports') }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-history me-1"></i> Voir l'historique d'imports
                    </a>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Effacer les messages d'erreur/success après 5 secondes
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Effacer les messages de session quand on quitte la page
    window.addEventListener('beforeunload', function() {
        // Optionnel : vous pouvez faire une requête AJAX pour effacer la session
        // fetch('/clear-session-messages', {method: 'POST'});
    });

    // Confirmation avant import
    document.getElementById('xmlImportForm').addEventListener('submit', function(e) {
        const fileInput = this.querySelector('#xml_file');
        if (!fileInput.files.length) {
            e.preventDefault();
            alert('Veuillez sélectionner un fichier XML.');
            return;
        }
        
        if (!confirm('Importer ce fichier XML dans la base de données ?')) {
            e.preventDefault();
        }
    });

    document.getElementById('xmlValidateForm').addEventListener('submit', function(e) {
        const fileInput = this.querySelector('#validation_xml_file');
        if (!fileInput.files.length) {
            e.preventDefault();
            alert('Veuillez sélectionner un fichier XML à valider.');
            return;
        }
    });

    document.getElementById('jsonImportForm').addEventListener('submit', function(e) {
        const fileInput = this.querySelector('#json_file');
        if (!fileInput.files.length) {
            e.preventDefault();
            alert('Veuillez sélectionner un fichier JSON.');
            return;
        }
    });
});
</script>
@endpush

<style>
.card {
    border-radius: 12px;
    border: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
    border-bottom: none;
}

.alert {
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}
</style>
@endsection