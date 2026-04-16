@extends('layouts.app')

@section('title', 'Nouvel Inventaire')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Réaliser un inventaire</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('inventory.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="product_id" class="form-label">Produit *</label>
                            <select class="form-select @error('product_id') is-invalid @enderror"
                                    id="product_id" name="product_id" required>
                                <option value="">Choisir un produit...</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" {{ isset($product) && $product->id == $p->id ? 'selected' : '' }}>
                                        {{ $p->sku }} - {{ $p->designation }} (Stock actuel: {{ $p->current_stock }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="physical_quantity" class="form-label">Quantité physique *</label>
                            <input type="number" class="form-control @error('physical_quantity') is-invalid @enderror"
                                   id="physical_quantity" name="physical_quantity" value="{{ old('physical_quantity') }}" required>
                            @error('physical_quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="inventory_date" class="form-label">Date d'inventaire *</label>
                            <input type="date" class="form-control @error('inventory_date') is-invalid @enderror"
                                   id="inventory_date" name="inventory_date" value="{{ old('inventory_date', date('Y-m-d')) }}" required>
                            @error('inventory_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="remarks" class="form-label">Remarques</label>
                            <textarea class="form-control" id="remarks"
                                      name="remarks" rows="3">{{ old('remarks') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Enregistrer l'inventaire</button>
                            <a href="{{ route('stock.index') }}" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
