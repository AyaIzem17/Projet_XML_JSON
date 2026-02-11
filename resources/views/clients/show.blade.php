@extends('layouts.app')

@section('title', 'Détails Client - ' . $client->nom . ' ' . $client->prenom)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Détails du Client</h2>
                    <div class="actions">
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('clients.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <!-- Informations personnelles -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user"></i> Informations personnelles
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%" class="text-muted">ID Client:</th>
                                            <td>
                                                <span class="badge bg-primary">#{{ $client->id }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Nom:</th>
                                            <td class="fw-bold">{{ $client->nom }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Prénom:</th>
                                            <td class="fw-bold">{{ $client->prenom }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Nom complet:</th>
                                            <td class="fw-bold">{{ $client->prenom }} {{ $client->nom }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Email:</th>
                                            <td>
                                                <a href="mailto:{{ $client->email }}" class="text-decoration-none">
                                                    <i class="fas fa-envelope"></i> {{ $client->email }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Téléphone:</th>
                                            <td>
                                                @if($client->telephone)
                                                    <a href="tel:{{ $client->telephone }}" class="text-decoration-none">
                                                        <i class="fas fa-phone"></i> {{ $client->telephone }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">Non renseigné</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Informations système -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-info-circle"></i> Informations système
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th class="text-muted">Date de création:</th>
                                            <td>
                                                <i class="fas fa-calendar-plus"></i> 
                                                {{ $client->created_at->format('d/m/Y à H:i') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Dernière modification:</th>
                                            <td>
                                                <i class="fas fa-calendar-check"></i> 
                                                {{ $client->updated_at->format('d/m/Y à H:i') }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Modifier le client
                                </a>
                                <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-list"></i> Retour à la liste
                                </a>
                                <!-- Optionnel : Bouton suppression -->
                                <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection