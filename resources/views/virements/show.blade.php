@extends('layouts.app')

@section('title', 'Détails du Virement #' . $virement->id)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Détails du Virement</h2>
                    <div class="virement-info">
                        <span class="badge bg-primary">#{{ $virement->id }}</span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Informations principales -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-info-circle"></i> Informations du virement
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%" class="text-muted">ID Virement:</th>
                                            <td><strong>#{{ $virement->id }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Montant:</th>
                                            <td>
                                                <span class="fw-bold fs-5 text-primary">
                                                    {{ number_format($virement->montant, 2, ',', ' ') }} €
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Statut:</th>
                                            <td>
                                                @if($virement->statut == 'réussi')
                                                    <span class="badge bg-success">Réussi</span>
                                                @elseif($virement->statut == 'échoué')
                                                    <span class="badge bg-danger">Échoué</span>
                                                @else
                                                    <span class="badge bg-warning">En attente</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Motif:</th>
                                            <td>{{ $virement->motif ?? 'Non spécifié' }}</td>
                                        </tr>
                                        @if($virement->raison_echec)
                                        <tr>
                                            <th class="text-muted">Raison échec:</th>
                                            <td class="text-danger">{{ $virement->raison_echec }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Compte émetteur -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-arrow-up"></i> Compte émetteur
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th class="text-muted">Client:</th>
                                            <td>
                                                <a href="{{ route('clients.show', $virement->compteEmetteur->client) }}" class="text-decoration-none">
                                                    {{ $virement->compteEmetteur->client->prenom }} {{ $virement->compteEmetteur->client->nom }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">RIB:</th>
                                            <td><code>{{ $virement->compteEmetteur->rib }}</code></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Solde actuel:</th>
                                            <td>
                                                <span class="fw-bold {{ $virement->compteEmetteur->solde >= 0 ? 'text-success' : 'text-danger' }}">
                                                    {{ number_format($virement->compteEmetteur->solde, 2, ',', ' ') }} €
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Compte destinataire -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-arrow-down"></i> Compte destinataire
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th class="text-muted">Client:</th>
                                            <td>
                                                <a href="{{ route('clients.show', $virement->compteDestinataire->client) }}" class="text-decoration-none">
                                                    {{ $virement->compteDestinataire->client->prenom }} {{ $virement->compteDestinataire->client->nom }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">RIB:</th>
                                            <td><code>{{ $virement->compteDestinataire->rib }}</code></td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Solde actuel:</th>
                                            <td>
                                                <span class="fw-bold {{ $virement->compteDestinataire->solde >= 0 ? 'text-success' : 'text-danger' }}">
                                                    {{ number_format($virement->compteDestinataire->solde, 2, ',', ' ') }} €
                                                </span>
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
                                        <i class="fas fa-clock"></i> Informations système
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th class="text-muted">Date création:</th>
                                            <td>
                                                <i class="fas fa-calendar-plus"></i> 
                                                {{ $virement->created_at->format('d/m/Y à H:i') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Dernière modification:</th>
                                            <td>
                                                <i class="fas fa-calendar-check"></i> 
                                                {{ $virement->updated_at->format('d/m/Y à H:i') }}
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
                                <a href="{{ route('virements.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Retour à la liste
                                </a>
                                <a href="{{ route('virements.create') }}" class="btn btn-primary">
                                    <i class="fas fa-money-bill-transfer"></i> Nouveau virement
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection