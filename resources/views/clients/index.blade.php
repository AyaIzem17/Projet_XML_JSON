@extends('layouts.app')

@section('title', 'Liste des Clients')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <!-- Header -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">
                        <i class="fas fa-users"></i> Liste des Clients
                    </h2>
                    <div>
                        <a href="{{ route('clients.create') }}" class="btn btn-primary me-2">
                            <i class="fas fa-plus"></i> Nouveau Client
                        </a>
                        <a href="{{ route('xml.index') }}" class="btn btn-success">
                            <i class="fas fa-file-import"></i> Import XML
                        </a>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body">
                    <!-- Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Table des clients -->
                    @if(isset($clients) && $clients->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom</th>
                                        <th>Prénom</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($clients as $client)
                                        <tr>
                                            <td>
                                                <span class="badge bg-secondary">#{{ $client->id }}</span>
                                            </td>
                                            <td><strong>{{ $client->nom }}</strong></td>
                                            <td>{{ $client->prenom }}</td>
                                            <td>
                                                <a href="mailto:{{ $client->email }}" class="text-decoration-none">
                                                    <i class="fas fa-envelope"></i> {{ $client->email }}
                                                </a>
                                            </td>
                                            <td>
                                                @if(!empty($client->telephone))
                                                    <a href="tel:{{ $client->telephone }}" class="text-decoration-none">
                                                        <i class="fas fa-phone"></i> {{ $client->telephone }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('clients.show', $client) }}" class="btn btn-info" title="Voir les détails">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" title="Supprimer">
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
                        <!-- Aucun client -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-users fa-4x text-muted"></i>
                            </div>
                            <h4 class="text-muted">Aucun client trouvé</h4>
                            <p class="text-muted mb-4">Commencez par ajouter votre premier client ou importer un XML.</p>
                            <a href="{{ route('clients.create') }}" class="btn btn-primary btn-lg me-2">
                                <i class="fas fa-plus"></i> Ajouter un client
                            </a>
                            <a href="{{ route('xml.index') }}" class="btn btn-success btn-lg">
                                <i class="fas fa-file-import"></i> Import XML
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
