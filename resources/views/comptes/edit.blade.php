@extends('layouts.app')

@section('title', 'Modifier le Compte - ' . $compte->rib)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Modifier le Compte</h2>
                    <div class="compte-info">
                        <span class="badge bg-primary">RIB: {{ $compte->rib }}</span>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('comptes.update', $compte) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="client_id" class="form-label">Client *</label>
                            <select class="form-control @error('client_id') is-invalid @enderror" 
                                    id="client_id" 
                                    name="client_id" 
                                    required>
                                <option value="">Sélectionnez un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" 
                                            {{ old('client_id', $compte->client_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->prenom }} {{ $client->nom }} ({{ $client->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="rib" class="form-label">RIB</label>
                            <input type="text" 
                                   class="form-control bg-light" 
                                   id="rib" 
                                   value="{{ $compte->rib }}" 
                                   readonly
                                   disabled>
                            <div class="form-text">Le RIB ne peut pas être modifié</div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="solde" class="form-label">Solde *</label>
                            <input type="number" 
                                   class="form-control @error('solde') is-invalid @enderror" 
                                   id="solde" 
                                   name="solde" 
                                   value="{{ old('solde', $compte->solde) }}" 
                                   step="0.01"
                                   min="0"
                                   required>
                            @error('solde')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Solde actuel en euros</div>
                        </div>

                        <!-- Informations sur le client actuel -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle"></i> Informations actuelles
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Client actuel:</strong><br>
                                        {{ $compte->client->prenom }} {{ $compte->client->nom }}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Solde actuel:</strong><br>
                                        <span class="fw-bold {{ $compte->solde >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ number_format($compte->solde, 2, ',', ' ') }} €
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Mettre à jour
                                </button>
                                <a href="{{ route('comptes.show', $compte) }}" class="btn btn-secondary">
                                    <i class="fas fa-eye"></i> Voir le compte
                                </a>
                                <a href="{{ route('comptes.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-list"></i> Retour à la liste
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection