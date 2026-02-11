@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">
                    <i class="fas fa-history me-2 text-primary"></i>Historique des Imports
                </h1>
                <div>
                    <a href="{{ route('xml.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i> Retour à l'import
                    </a>
                    @if(isset($imports) && count($imports) > 0)
                        <button type="button" class="btn btn-outline-danger ms-2" data-bs-toggle="modal" data-bs-target="#clearHistoryModal">
                            <i class="fas fa-trash me-1"></i> Nettoyer
                        </button>
                    @endif
                </div>
            </div>
            <p class="text-muted mb-0">Consultez l'historique des imports XML effectués</p>
        </div>
    </div>

    {{-- Statistiques --}}
    @if(isset($fileCount))
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-1">Total Imports</h6>
                            <h2 class="mb-0">{{ count($imports) }}</h2>
                        </div>
                        <i class="fas fa-database fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-1">Fichiers stockés</h6>
                            <h2 class="mb-0">{{ $fileCount }}</h2>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            @php
                $successCount = isset($imports) ? collect($imports)->where('status', 'success')->count() : 0;
            @endphp
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-1">Importations réussies</h6>
                            <h2 class="mb-0">{{ $successCount }}</h2>
                        </div>
                        <i class="fas fa-check-circle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            @php
                $errorCount = isset($imports) ? collect($imports)->where('status', 'error')->count() : 0;
            @endphp
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-1">Importations échouées</h6>
                            <h2 class="mb-0">{{ $errorCount }}</h2>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Tableau des imports --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Liste des imports
                    </h5>
                </div>
                <div class="card-body">
                    @if(empty($imports))
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Aucun import enregistré</h4>
                            <p class="text-muted">Commencez par importer des fichiers XML</p>
                            <a href="{{ route('xml.index') }}" class="btn btn-primary mt-2">
                                <i class="fas fa-plus me-1"></i> Nouvel import
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover" id="importsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Fichier</th>
                                        <th>Statut</th>
                                        <th>Message</th>
                                        <th>Utilisateur</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($imports as $import)
                                    <tr>
                                        <td>
                                            <span class="d-block">{{ \Carbon\Carbon::parse($import->created_at ?? $import['created_at'])->format('d/m/Y') }}</span>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($import->created_at ?? $import['created_at'])->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <i class="fas fa-file-code text-primary me-2"></i>
                                            {{ $import->file_name ?? $import['file_name'] }}
                                            @if(isset($import->size) || isset($import['size']))
                                                <br>
                                                <small class="text-muted">
                                                    {{ number_format(($import->size ?? $import['size']) / 1024, 2) }} KB
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $status = $import->status ?? $import['status'] ?? 'pending';
                                                $statusColors = [
                                                    'success' => 'success',
                                                    'error' => 'danger',
                                                    'pending' => 'warning'
                                                ];
                                                $statusIcons = [
                                                    'success' => 'check-circle',
                                                    'error' => 'exclamation-triangle',
                                                    'pending' => 'clock'
                                                ];
                                                $statusTexts = [
                                                    'success' => 'Réussi',
                                                    'error' => 'Échoué',
                                                    'pending' => 'En attente'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$status] ?? 'secondary' }}">
                                                <i class="fas fa-{{ $statusIcons[$status] ?? 'question' }} me-1"></i>
                                                {{ $statusTexts[$status] ?? $status }}
                                            </span>
                                        </td>
                                        <td>
                                            @if(isset($import->message) || isset($import['message']))
                                                <span class="d-inline-block text-truncate" style="max-width: 300px;" 
                                                      title="{{ $import->message ?? $import['message'] }}">
                                                    {{ $import->message ?? $import['message'] }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($import->user_name))
                                                <i class="fas fa-user me-1"></i> {{ $import->user_name }}
                                            @elseif(isset($import->user_id))
                                                <i class="fas fa-user me-1"></i> ID: {{ $import->user_id }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                @if(Storage::exists('uploads/xml/' . ($import->file_name ?? $import['file_name'])))
                                                    <a href="{{ route('xml.show', ['file' => $import->file_name ?? $import['file_name']]) }}" 
                                                       class="btn btn-outline-info" 
                                                       target="_blank"
                                                       title="Voir le fichier">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @endif
                                                
                                                @if(isset($import->id) && $this->tableExists('import_logs'))
                                                    <form action="{{ route('xml.delete', $import->id) }}" 
                                                          method="POST" 
                                                          class="d-inline"
                                                          onsubmit="return confirm('Supprimer ce log d\'import ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        {{-- Pagination si beaucoup d'imports --}}
                        @if(count($imports) > 20)
                        <div class="d-flex justify-content-center mt-3">
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    <li class="page-item disabled">
                                        <span class="page-link">Précédent</span>
                                    </li>
                                    <li class="page-item active"><span class="page-link">1</span></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Suivant</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        @endif
                    @endif
                </div>
                <div class="card-footer bg-white text-end">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        {{ count($imports) }} import(s) au total
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de nettoyage --}}
<div class="modal fade" id="clearHistoryModal" tabindex="-1" aria-labelledby="clearHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="clearHistoryModalLabel">
                    <i class="fas fa-trash me-2 text-danger"></i>Nettoyer l'historique
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer les logs d'import de plus de 30 jours ?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Cette action est irréversible. Seuls les anciens logs seront supprimés.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form action="{{ route('xml.clear-history') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Nettoyer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 12px;
        border: 1px solid #e9ecef;
        transition: transform 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .table th {
        font-weight: 600;
        border-top: none;
        background-color: #f8f9fa;
    }
    
    .badge {
        padding: 0.5em 0.8em;
        font-size: 0.85em;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
    }
    
    #importsTable tbody tr {
        transition: background-color 0.15s;
    }
    
    #importsTable tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    @media (max-width: 768px) {
        .card-header h5 {
            font-size: 1.1rem;
        }
        
        .table {
            font-size: 0.9rem;
        }
        
        .btn-group {
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .btn-group .btn {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des tooltips Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Filtre de recherche
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'form-control mb-3';
    searchInput.placeholder = 'Rechercher dans l\'historique...';
    searchInput.style.maxWidth = '300px';
    
    const table = document.getElementById('importsTable');
    if (table) {
        const thead = table.querySelector('thead');
        const headerRow = document.createElement('tr');
        const headerCell = document.createElement('th');
        headerCell.colSpan = 6;
        headerCell.appendChild(searchInput);
        headerRow.appendChild(headerCell);
        thead.insertBefore(headerRow, thead.firstChild);
        
        // Fonction de filtrage
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }
    
    // Confirmation avant suppression
    const deleteForms = document.querySelectorAll('form[action*="delete"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endpush