@extends('layouts.app')

@section('title', 'Historique des Virements')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">
                        <i class="fas fa-exchange-alt"></i> Historique des Virements
                    </h2>
                    <a href="{{ route('virements.create') }}" class="btn btn-primary">
                        <i class="fas fa-money-bill-transfer"></i> Nouveau Virement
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

                    @if(isset($virements) && $virements->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>Émetteur</th>
                                        <th>Destinataire</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($virements as $virement)
                                    <tr>
                                        <td>{{ $virement->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            {{ $virement->compteEmetteur?->client?->prenom ?? 'N/A' }} {{ $virement->compteEmetteur?->client?->nom ?? '' }}
                                            <br><small class="text-muted">{{ $virement->compteEmetteur?->rib ?? 'RIB manquant' }}</small>
                                        </td>

                                        <td>
                                            {{ $virement->compteDestinataire?->client?->prenom ?? 'N/A' }} {{ $virement->compteDestinataire?->client?->nom ?? '' }}
                                            <br><small class="text-muted">{{ $virement->compteDestinataire?->rib ?? 'RIB manquant' }}</small>
                                        </td>
                                        
                                        <td>
                                            <span class="virementfw-bold">
                                                {{ number_format($virement->montant, 2, ',', ' ') }} MAD
                                            </span>
                                        </td>
                                       <td>
                                                 @if($virement->statut == 'approuve')
                                            <span class="badge bg-success">Réussi</span>
                                                @elseif($virement->statut == 'rejete')
                                            <span class="badge bg-danger">Échoué</span>
                                                @if($virement->raison_echec)
                                             <br><small class="text-muted">{{ Str::limit($virement->raison_echec, 30) }}</small>
                                              @endif
                                                 @else
                                                <span class="badge bg-warning">En attente</span>
                                                @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('virements.show', $virement) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Détails
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $virements->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-exchange-alt fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted">Aucun virement trouvé</h4>
                            <a href="{{ route('virements.create') }}" class="btn btn-primary">
                                Effectuer le premier virement
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection