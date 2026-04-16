@extends('layouts.app')

@section('title', 'Gestion des alertes')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-bell"></i>
                        <span class="arabic-text ms-2">إدارة التنبيهات</span>
                        <small class="ms-2">Gestion des alertes</small>
                    </h4>
                    <div>
                        <a href="{{ route('alerts.export') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-download"></i> Exporter
                        </a>
                        <form action="{{ route('alerts.clear-resolved') }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-warning btn-sm"
                                    onclick="return confirm('Supprimer toutes les alertes résolues ?')">
                                <i class="bi bi-trash"></i> Nettoyer
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Statistiques -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total</h5>
                                    <h2>{{ $stats['total'] }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Non lues</h5>
                                    <h2>{{ $stats['unread'] }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Non résolues</h5>
                                    <h2>{{ $stats['unresolved'] }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Stock bas</h5>
                                    <h2>{{ $stats['low_stock'] }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau des alertes -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Type</th>
                                    <th>Message</th>
                                    <th>Produit</th>
                                    <th>Lu</th>
                                    <th>Résolu</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($alerts as $alert)
                                <tr class="{{ !$alert->is_read ? 'table-warning' : '' }}">
                                    <td>{{ $alert->id }}</td>
                                    <td>
                                        @if($alert->type == 'low_stock')
                                            <span class="badge bg-warning">Stock bas</span>
                                        @else
                                            <span class="badge bg-info">{{ $alert->type }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $alert->message }}</td>
                                    <td>
                                        @if($alert->product)
                                            <a href="{{ route('stock.show', $alert->product) }}">
                                                {{ $alert->product->designation }}
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($alert->is_read)
                                            <i class="bi bi-check-circle-fill text-success"></i>
                                        @else
                                            <i class="bi bi-x-circle-fill text-danger"></i>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($alert->is_resolved)
                                            <i class="bi bi-check-circle-fill text-success"></i>
                                        @else
                                            <i class="bi bi-x-circle-fill text-danger"></i>
                                        @endif
                                    </td>
                                    <td>{{ $alert->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if(!$alert->is_read)
                                            <form action="{{ route('alerts.mark-read', $alert) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-info" title="Marquer comme lu">
                                                    <i class="bi bi-check2"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if(!$alert->is_resolved)
                                            <form action="{{ route('alerts.mark-resolved', $alert) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Marquer comme résolu">
                                                    <i class="bi bi-check2-all"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('alerts.destroy', $alert) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer"
                                                    onclick="return confirm('Supprimer cette alerte ?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
                                        <span class="arabic-text">لا توجد تنبيهات</span><br>
                                        Aucune alerte trouvée
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(method_exists($alerts, 'links'))
                        <div class="mt-3">
                            {{ $alerts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
