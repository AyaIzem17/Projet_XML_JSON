@extends('layouts.app')

@section('title', 'Effectuer un Virement')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="mb-0">
                        <i class="fas fa-money-bill-transfer"></i> Effectuer un Virement
                    </h2>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('virements.effectuer') }}" id="virementForm">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="compte_emetteur_id" class="form-label">Compte émetteur *</label>
                            <select class="form-control @error('compte_emetteur_id') is-invalid @enderror" 
                                    id="compte_emetteur_id" 
                                    name="compte_emetteur_id" 
                                    required>
                                <option value="">Sélectionnez un compte émetteur</option>
                                @foreach($comptes as $compte)
                                    <option value="{{ $compte->id }}" 
                                            data-solde="{{ $compte->solde }}"
                                            {{ old('compte_emetteur_id') == $compte->id ? 'selected' : '' }}>
                                        {{ $compte->client->prenom }} {{ $compte->client->nom }} 
                                        - {{ $compte->rib }} 
                                        (Solde: {{ number_format($compte->solde, 2, ',', ' ') }} €)
                                    </option>
                                @endforeach
                            </select>
                            @error('compte_emetteur_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="solde-info"></div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="compte_destinataire_id" class="form-label">Compte destinataire *</label>
                            <select class="form-control @error('compte_destinataire_id') is-invalid @enderror" 
                                    id="compte_destinataire_id" 
                                    name="compte_destinataire_id" 
                                    required>
                                <option value="">Sélectionnez un compte destinataire</option>
                                @foreach($comptes as $compte)
                                    <option value="{{ $compte->id }}" 
                                            {{ old('compte_destinataire_id') == $compte->id ? 'selected' : '' }}>
                                        {{ $compte->client->prenom }} {{ $compte->client->nom }} - {{ $compte->rib }}
                                    </option>
                                @endforeach
                            </select>
                            @error('compte_destinataire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="montant" class="form-label">Montant *</label>
                            <input type="number" 
                                   class="form-control @error('montant') is-invalid @enderror" 
                                   id="montant" 
                                   name="montant" 
                                   value="{{ old('montant') }}" 
                                   step="0.01"
                                   min="0.01"
                                   required>
                            @error('montant')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="validation-message"></div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="motif" class="form-label">Motif (optionnel)</label>
                            <input type="text" 
                                   class="form-control @error('motif') is-invalid @enderror" 
                                   id="motif" 
                                   name="motif" 
                                   value="{{ old('motif') }}"
                                   placeholder="Ex: Remboursement, Achat...">
                            @error('motif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Information :</strong> Le virement sera vérifié et exécuté immédiatement.
                            Les soldes des comptes seront mis à jour automatiquement.
                        </div>

                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary" id="submit-btn">
                                <i class="fas fa-paper-plane"></i> Effectuer le virement
                            </button>
                            <a href="{{ route('virements.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const compteEmetteurSelect = document.getElementById('compte_emetteur_id');
    const montantInput = document.getElementById('montant');
    const soldeInfo = document.getElementById('solde-info');
    const validationMessage = document.getElementById('validation-message');
    const submitBtn = document.getElementById('submit-btn');

    function updateSoldeInfo() {
        const selectedOption = compteEmetteurSelect.options[compteEmetteurSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            const solde = selectedOption.getAttribute('data-solde');
            soldeInfo.innerHTML = `<strong>Solde disponible : ${parseFloat(solde).toFixed(2)} €</strong>`;
        } else {
            soldeInfo.innerHTML = '';
        }
        validateVirement();
    }

    function validateVirement() {
        const compteEmetteurId = compteEmetteurSelect.value;
        const compteDestinataireId = document.getElementById('compte_destinataire_id').value;
        const montant = parseFloat(montantInput.value);
        
        if (!compteEmetteurId || !compteDestinataireId || !montant) {
            validationMessage.innerHTML = '';
            submitBtn.disabled = false;
            return;
        }

        if (compteEmetteurId === compteDestinataireId) {
            validationMessage.innerHTML = '<span class="text-danger">⚠️ Impossible de faire un virement vers le même compte</span>';
            submitBtn.disabled = true;
            return;
        }

        const selectedOption = compteEmetteurSelect.options[compteEmetteurSelect.selectedIndex];
        const solde = parseFloat(selectedOption.getAttribute('data-solde'));

        if (montant > solde) {
            validationMessage.innerHTML = `<span class="text-danger">❌ Solde insuffisant. Il manque ${(montant - solde).toFixed(2)} MAD</span>`;
            submitBtn.disabled = true;
        } else {
            validationMessage.innerHTML = `<span class="text-success">✅ Virement possible. Nouveau solde : ${(solde - montant).toFixed(2)} MAD</span>`;
            submitBtn.disabled = false;
        }
    }

    compteEmetteurSelect.addEventListener('change', updateSoldeInfo);
    montantInput.addEventListener('input', validateVirement);
    document.getElementById('compte_destinataire_id').addEventListener('change', validateVirement);

    // Initialisation
    updateSoldeInfo();
});
</script>
@endsection