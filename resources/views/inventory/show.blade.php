@extends('layouts.app')

@section('title', 'Détail inventaire')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Détail de l'inventaire #{{ $inventory->id }}</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 200px;">Date d'inventaire</th>
                            <td>{{ $inventory->inventory_date->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Produit</th>
                            <td>
                                <a href="{{ route('stock.show', $inventory->product) }}">
                                    {{ $inventory->product->designation }}
                                </a>
                                <br>
                                <small>SKU: {{ $inventory->product->sku }}</small>
                            </td>
                        </tr>
                        <tr>
                            <th>Quantité théorique</th>
                            <td>{{ $inventory->theoretical_quantity }} {{ $inventory->product->unit }}</td>
                        </tr>
                        <tr>
                            <th>Quantité physique</th>
                            <td>{{ $inventory->physical_quantity }} {{ $inventory->product->unit }}</td>
                        </tr>
                        <tr>
                            <th>Différence</th>
                            <td class="{{ $inventory->difference > 0 ? 'text-success' : ($inventory->difference < 0 ? 'text-danger' : '') }}">
                                {{ $inventory->difference > 0 ? '+' : '' }}{{ $inventory->difference }} {{ $inventory->product->unit }}
                                @if($inventory->difference > 0)
                                    (Excédent)
                                @elseif($inventory->difference < 0)
                                    (Manquant)
                                @else
                                    (Égal)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Remarques</th>
                            <td>{{ $inventory->remarks ?? 'Aucune remarque' }}</td>
                        </tr>
                        <tr>
                            <th>Créé par</th>
                            <td>{{ $inventory->created_by ?? 'Système' }}</td>
                        </tr>
                        <tr>
                            <th>Créé le</th>
                            <td>{{ $inventory->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        @if($inventory->updated_at != $inventory->created_at)
                        <tr>
                            <th>Modifié le</th>
                            <td>{{ $inventory->updated_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        @endif
                    </table>

                    @if($inventory->difference != 0)
                    <div class="alert alert-info mt-3">
                        <i class="bi bi-info-circle"></i>
                        Une différence de stock a été détectée. Un mouvement d'ajustement automatique a été créé.
                    </div>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour à la liste
                        </a>
                        <a href="{{ route('stock.show', $inventory->product) }}" class="btn btn-info">
                            <i class="bi bi-box"></i> Voir la fiche produit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
