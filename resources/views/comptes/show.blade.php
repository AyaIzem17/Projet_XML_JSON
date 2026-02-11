@extends('layouts.app')

@section('title', 'Détails Compte - ' . $compte->rib)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Détails du Compte</h2>
                    <div class="actions">
                        <a href="{{ route('comptes.edit', $compte) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('comptes.index') }}" class="btn btn-secondary btn-sm">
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
                        <!-- Informations du compte -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-wallet"></i> Informations du compte
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%" class="text-muted">ID Compte:</th>
                                            <td>
                                                <span class="badge bg-primary">#{{ $compte->id }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">RIB:</th>
                                            <td>
                                                <code class="fw-bold">{{ $compte->rib }}</code>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Solde:</th>
                                            <td>
                                                <span class="fw-bold fs-5 {{ $compte->solde >= 0 ? 'text-success' : 'text-danger' }}">
                                                    {{ number_format($compte->solde, 2, ',', ' ') }} €
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Informations du client -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user"></i> Client titulaire
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th class="text-muted">Nom:</th>
                                            <td class="fw-bold">{{ $compte->client->nom }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Prénom:</th>
                                            <td class="fw-bold">{{ $compte->client->prenom }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Email:</th>
                                            <td>
                                                <a href="mailto:{{ $compte->client->email }}" class="text-decoration-none">
                                                    <i class="fas fa-envelope"></i> {{ $compte->client->email }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Téléphone:</th>
                                            <td>
                                                @if($compte->client->telephone)
                                                    <a href="tel:{{ $compte->client->telephone }}" class="text-decoration-none">
                                                        <i class="fas fa-phone"></i> {{ $compte->client->telephone }}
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
                    </div>

                    <!-- Informations système -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-info-circle"></i> Informations système
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Date de création:</strong><br>
                                            <i class="fas fa-calendar-plus"></i> 
                                            {{ $compte->created_at->format('d/m/Y à H:i') }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Dernière modification:</strong><br>
                                            <i class="fas fa-calendar-check"></i> 
                                            {{ $compte->updated_at->format('d/m/Y à H:i') }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Nombre de comptes du client:</strong><br>
                                            <i class="fas fa-wallet"></i> 
                                            {{ $compte->client->comptes->count() }} compte(s)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('comptes.edit', $compte) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Modifier le compte
                                </a>
                                <a href="{{ route('comptes.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-list"></i> Retour à la liste
                                </a>
                                <!-- Bouton suppression conditionnel -->
                                @if($compte->solde == 0)
                                <form action="{{ route('comptes.destroy', $compte) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce compte ?')">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                                @else
                                <button class="btn btn-danger disabled" title="Impossible de supprimer un compte avec un solde positif">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection