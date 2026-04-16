@extends('layouts.app')

@section('title', 'Liste des inventaires')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Historique des inventaires</h3>
            <div class="card-tools">
                <a href="{{ route('inventory.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Nouvel inventaire
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Produit</th>
                            <th>Qté théorique</th>
                            <th>Qté physique</th>
                            <th>Différence</th>
                            <th>Créé par</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventories ?? [] as $inventory)
                        <tr>
                            <td>{{ $inventory->id }}</td>
                            <td>{{ $inventory->inventory_date->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('stock.show', $inventory->product) }}">
                                    {{ $inventory->product->designation }}
                                </a>
                            </td>
                            <td>{{ $inventory->theoretical_quantity }}</td>
                            <td>{{ $inventory->physical_quantity }}</td>
                            <td class="{{ $inventory->difference > 0 ? 'text-success' : ($inventory->difference < 0 ? 'text-danger' : '') }}">
                                {{ $inventory->difference > 0 ? '+' : '' }}{{ $inventory->difference }}
                            </td>
                            <td>{{ $inventory->created_by ?? 'Système' }}</td>
                            <td>
                                <a href="{{ route('inventory.show', $inventory) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Aucun inventaire trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(isset($inventories) && method_exists($inventories, 'links'))
                <div class="mt-3">
                    {{ $inventories->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
