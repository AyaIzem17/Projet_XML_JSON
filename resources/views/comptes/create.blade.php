@extends('layouts.app')

@section('title', 'Créer un Compte Bancaire')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="mb-0">
                        <i class="fas fa-plus-circle"></i> Créer un Nouveau Compte
                    </h2>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('comptes.store') }}">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="client_id" class="form-label">Client *</label>
                            <select class="form-control @error('client_id') is-invalid @enderror" 
                                    id="client_id" 
                                    name="client_id" 
                                    required>
                                <option value="">Sélectionnez un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->prenom }} {{ $client->nom }} ({{ $client->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="solde_initial" class="form-label">Solde initial (optionnel)</label>
                            <input type="number" 
                                   class="form-control @error('solde_initial') is-invalid @enderror" 
                                   id="solde_initial" 
                                   name="solde_initial" 
                                   value="{{ old('solde_initial', 0) }}"
                                   step="0.01"
                                   min="0">
                            @error('solde_initial')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Laissez 0 pour un compte vierge</div>
                        </div>

                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Créer le compte
                            </button>
                            <a href="{{ route('comptes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection