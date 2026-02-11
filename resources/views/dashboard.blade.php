@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
<div class="container">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon text-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number text-primary">{{ $stats['clients_actifs'] }}</div>
                <div class="stat-label">Clients Actifs</div>
                <div class="stat-change {{ $stats['croissance_clients'] >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $stats['croissance_clients'] >= 0 ? 'up' : 'down' }} me-1"></i>
                    {{ abs($stats['croissance_clients']) }}% ce mois
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card success">
                <div class="stat-icon text-success">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-number text-success">{{ $stats['comptes_ouverts'] }}</div>
                <div class="stat-label">Comptes Ouverts</div>
                <div class="stat-change {{ $stats['croissance_comptes'] >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $stats['croissance_comptes'] >= 0 ? 'up' : 'down' }} me-1"></i>
                    {{ abs($stats['croissance_comptes']) }}% ce mois
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card warning">
                <div class="stat-icon text-warning">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="stat-number text-warning">{{ $stats['virements_aujourdhui'] }}</div>
                <div class="stat-label">Virements Aujourd'hui</div>
                <div class="stat-change {{ $stats['croissance_virements'] >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $stats['croissance_virements'] >= 0 ? 'up' : 'down' }} me-1"></i>
                    {{ abs($stats['croissance_virements']) }}% hier
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card danger">
                <div class="stat-icon text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-number text-danger">{{ $stats['virements_en_attente'] }}</div>
                <div class="stat-label">Virements en Attente</div>
                <div class="stat-change negative">
                    <i class="fas fa-clock me-1"></i>
                    En attente de validation
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Activities Row -->
    <div class="row">
        <!-- Left Column - Charts -->
        <div class="col-lg-8">
            <!-- Financial Chart -->
            <div class="chart-container mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Activité Financière
                    </h5>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary active">7j</button>
                        <button class="btn btn-outline-primary">30j</button>
                        <button class="btn btn-outline-primary">90j</button>
                    </div>
                </div>
                <div class="chart-placeholder">
                    <div class="text-center">
                        <i class="fas fa-chart-line fa-3x mb-3"></i>
                        <p>Graphique d'activité financière</p>
                        <small>Basé sur les données réelles des virements</small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions-container">
                <h5 class="mb-3">
                    <i class="fas fa-bolt me-2"></i>Actions Rapides
                </h5>
                <div class="row">
                    <div class="col-md-3 col-6">
                        <div class="action-card" onclick="location.href='{{ route('clients.create') }}'">
                            <div class="action-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="action-text">Nouveau Client</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="action-card" onclick="location.href='{{ route('comptes.create') }}'">
                            <div class="action-icon">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <div class="action-text">Nouveau Compte</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="action-card" onclick="location.href='{{ route('virements.create') }}'">
                            <div class="action-icon">
                                <i class="fas fa-exchange-alt"></i>
                            </div>
                            <div class="action-text">Nouveau Virement</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="action-card" onclick="location.href='{{ route('xml.index') }}'">
                            <div class="action-icon">
                                <i class="fas fa-file-import"></i>
                            </div>
                            <div class="action-text">Importer XML</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="action-card" onclick="generateReport()">
                            <div class="action-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="action-text">Générer Rapport</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Recent Activity -->
        <div class="col-lg-4">
            <div class="recent-activity-container">
                <h5 class="mb-3">
                    <i class="fas fa-history me-2"></i>Activité Récente
                </h5>
                <div class="activity-list">
                    @forelse($activite_recente as $virement)
                    <div class="activity-item">
                        <div class="activity-icon {{ $virement->statut == 'approuve' ? 'success' : ($virement->statut == 'en_attente' ? 'warning' : 'danger') }}">
                            <i class="fas fa-{{ $virement->statut == 'approuve' ? 'check' : ($virement->statut == 'en_attente' ? 'clock' : 'times') }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">
                                Virement {{ $virement->statut == 'approuve' ? 'approuvé' : ($virement->statut == 'en_attente' ? 'en attente' : 'rejeté') }}
                            </div>
                            <div class="activity-desc">
                                @if($virement->compteEmetteur && $virement->compteDestinataire)
                                    De {{ $virement->compteEmetteur->numero_compte }} vers {{ $virement->compteDestinataire->numero_compte }}
                                @else
                                    Virement #{{ $virement->id }}
                                @endif
                                - {{ number_format($virement->montant, 2) }} MAD
                            </div>
                            <div class="activity-time">{{ $virement->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p>Aucune activité récente</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Dashboard Specific Styles */
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border-left: 5px solid var(--primary);
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), transparent);
    }

    .stat-card.success::before { background: linear-gradient(90deg, var(--success), transparent); }
    .stat-card.warning::before { background: linear-gradient(90deg, var(--warning), transparent); }
    .stat-card.danger::before { background: linear-gradient(90deg, var(--danger), transparent); }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .stat-card.success { border-left-color: var(--success); }
    .stat-card.warning { border-left-color: var(--warning); }
    .stat-card.danger { border-left-color: var(--danger); }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.9;
        margin-bottom: 1rem;
        text-align: center;
    }

    .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .stat-label {
        color: #6c757d;
        font-weight: 600;
        font-size: 0.95rem;
        text-align: center;
        margin-bottom: 0.5rem;
    }

    .stat-change {
        font-size: 0.85rem;
        font-weight: 600;
        text-align: center;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        display: inline-block;
    }

    .stat-change.positive { 
        background: rgba(39, 174, 96, 0.1); 
        color: var(--success);
    }
    .stat-change.negative { 
        background: rgba(231, 76, 60, 0.1); 
        color: var(--danger);
    }

    /* Chart Container */
    .chart-container {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
    }

    .chart-placeholder {
        height: 300px;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        border: 2px dashed #dee2e6;
    }

    /* Quick Actions */
    .quick-actions-container {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
    }

    .action-card {
        padding: 1.5rem 1rem;
        text-align: center;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-bottom: 1rem;
        background: white;
    }

    .action-card:hover {
        border-color: var(--primary);
        background: linear-gradient(135deg, #f8f9ff, #e3f2fd);
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(52, 152, 219, 0.15);
    }

    .action-icon {
        font-size: 2rem;
        color: var(--primary);
        margin-bottom: 0.8rem;
    }

    .action-text {
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.9rem;
    }

    /* Recent Activity */
    .recent-activity-container {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
        height: fit-content;
    }

    .activity-list {
        max-height: 500px;
        overflow-y: auto;
    }

    .activity-item {
        padding: 1rem;
        border-bottom: 1px solid #f1f3f4;
        display: flex;
        align-items: flex-start;
        transition: all 0.3s ease;
        border-radius: 8px;
        margin-bottom: 0.5rem;
    }

    .activity-item:hover {
        background: #f8f9fa;
        transform: translateX(5px);
    }

    .activity-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .activity-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .activity-icon.success { 
        background: linear-gradient(135deg, rgba(39, 174, 96, 0.15), rgba(39, 174, 96, 0.05)); 
        color: var(--success); 
        border: 1px solid rgba(39, 174, 96, 0.2);
    }
    .activity-icon.warning { 
        background: linear-gradient(135deg, rgba(243, 156, 18, 0.15), rgba(243, 156, 18, 0.05)); 
        color: var(--warning); 
        border: 1px solid rgba(243, 156, 18, 0.2);
    }
    .activity-icon.danger { 
        background: linear-gradient(135deg, rgba(231, 76, 60, 0.15), rgba(231, 76, 60, 0.05)); 
        color: var(--danger); 
        border: 1px solid rgba(231, 76, 60, 0.2);
    }
    .activity-icon.info { 
        background: linear-gradient(135deg, rgba(23, 162, 184, 0.15), rgba(23, 162, 184, 0.05)); 
        color: var(--info); 
        border: 1px solid rgba(23, 162, 184, 0.2);
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 700;
        margin-bottom: 0.3rem;
        color: #2c3e50;
        font-size: 0.95rem;
    }

    .activity-desc {
        color: #6c757d;
        font-size: 0.85rem;
        margin-bottom: 0.3rem;
        line-height: 1.4;
    }

    .activity-time {
        color: #95a5a6;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .empty-state {
        text-align: center;
        padding: 2rem 1rem;
        color: #95a5a6;
    }

    /* Scrollbar personnalisé */
    .activity-list::-webkit-scrollbar {
        width: 6px;
    }

    .activity-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .activity-list::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    .activity-list::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stat-card {
            padding: 1rem;
        }
        
        .stat-number {
            font-size: 1.8rem;
        }
        
        .action-card {
            padding: 1rem 0.5rem;
        }
        
        .action-icon {
            font-size: 1.5rem;
        }
    }
</style>

<script>
    function generateReport() {
        alert('Génération du rapport en cours...');
        // Logique de génération de rapport
    }

    // Animation au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des cartes de statistiques
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 200);
        });
    });
</script>
@endsection