@extends('layouts.app')

@section('title', 'Liste des Comptes Bancaires')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">
                        <i class="fas fa-wallet"></i> Liste des Comptes Bancaires
                    </h2>
                    <a href="{{ route('comptes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouveau Compte
                    </a>
                    <a href="{{ route('xml.index') }}" class="btn btn-success">
                            <i class="fas fa-file-import"></i> Import XML
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($comptes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>RIB</th>
                                        <th>Client</th>
                                        <th>Solde</th>
                                        <th>Date Création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($comptes as $compte)
                                    <tr>
                                        <td>{{ $compte->id }}</td>
                                        <td>
                                            <code>{{ $compte->rib }}</code>
                                        </td>
                                        <td>
                                            <a href="{{ route('clients.show', $compte->client) }}">
                                                {{ $compte->client->prenom }} {{ $compte->client->nom }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="fw-bold {{ $compte->solde >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ number_format($compte->solde, 2, ',', ' ') }} MAD
                                            </span>
                                        </td>
                                        <td>{{ $compte->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('comptes.show', $compte) }}" class="btn btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('comptes.edit', $compte) }}" class="btn btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('comptes.destroy', $compte) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" 
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce compte ?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-wallet fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted">Aucun compte trouvé</h4>
                            <a href="{{ route('comptes.create') }}" class="btn btn-primary">
                                Créer le premier compte
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection