@extends('layouts.app')

@section('title', 'Comptes de ' . $client->prenom . ' ' . $client->nom)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">
                        <i class="fas fa-wallet"></i> Comptes de {{ $client->prenom }} {{ $client->nom }}
                    </h2>
                    <div class="actions">
                        <a href="{{ route('comptes.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Nouveau Compte
                        </a>
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-user"></i> Profil Client
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Résumé du client -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Nombre de comptes</h5>
                                    <h3 class="text-primary">{{ $client->comptes->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Solde total</h5>
                                    <h3 class="text-success">{{ number_format($client->solde_total, 2, ',', ' ') }} €</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Client depuis</h5>
                                    <h6 class="text-muted">{{ $client->created_at->format('d/m/Y') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des comptes -->
                    @if($client->comptes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>RIB</th>
                                        <th>Solde</th>
                                        <th>Date Création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($client->comptes as $compte)
                                    <tr>
                                        <td>
                                            <code>{{ $compte->rib }}</code>
                                        </td>
                                        <td>
                                            <span class="fw-bold {{ $compte->solde >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ number_format($compte->solde, 2, ',', ' ') }} €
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
                            <h4 class="text-muted">Aucun compte pour ce client</h4>
                            <a href="{{ route('comptes.create') }}" class="btn btn-primary">
                                Créer un compte
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection