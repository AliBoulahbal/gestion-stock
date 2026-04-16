<div class="row g-3">
    <!-- Colonne des entrées -->
    <div class="col-md-4">
        <div class="card h-100 border-success">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center py-2">
                <div>
                    <i class="bi bi-arrow-down-circle"></i>
                    <span class="arabic-text ms-1">الواردات</span>
                    <small class="ms-2">Entrées</small>
                </div>
                <span class="badge bg-light text-dark">{{ $entries->count() }}</span>
            </div>
            <div class="card-body p-0">
                @if($entries->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        <span class="arabic-text">لا توجد واردات اليوم</span>
                        <br>
                        <small>Aucune entrée aujourd'hui</small>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($entries as $entry)
                            <div class="list-group-item list-group-item-action"
                                 onclick="showMovementDetails({{ $entry->id }})"
                                 style="cursor: pointer;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $entry->product->designation ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-truck"></i> {{ $entry->supplier->name ?? $entry->supplier_name ?? 'N/A' }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success fs-6">+{{ $entry->quantity }}</span>
                                        <br>
                                        <small>{{ $entry->document_ref }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Colonne des sorties -->
    <div class="col-md-4">
        <div class="card h-100 border-danger">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center py-2">
                <div>
                    <i class="bi bi-arrow-up-circle"></i>
                    <span class="arabic-text ms-1">الصادرات</span>
                    <small class="ms-2">Sorties</small>
                </div>
                <span class="badge bg-light text-dark">{{ $exits->count() }}</span>
            </div>
            <div class="card-body p-0">
                @if($exits->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        <span class="arabic-text">لا توجد صادرات اليوم</span>
                        <br>
                        <small>Aucune sortie aujourd'hui</small>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($exits as $exit)
                            <div class="list-group-item list-group-item-action"
                                 onclick="showMovementDetails({{ $exit->id }})"
                                 style="cursor: pointer;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $exit->product->designation ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-person"></i> {{ $exit->customer ?? $exit->service_destination ?? 'N/A' }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-danger fs-6">-{{ $exit->quantity }}</span>
                                        <br>
                                        <small>{{ $exit->document_ref }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Colonne des services -->
    <div class="col-md-4">
        <div class="card h-100 border-info">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center py-2">
                <div>
                    <i class="bi bi-gear"></i>
                    <span class="arabic-text ms-1">الخدمات</span>
                    <small class="ms-2">Services</small>
                </div>
                <span class="badge bg-light text-dark">{{ $services->count() }}</span>
            </div>
            <div class="card-body p-0">
                @if($services->isEmpty())
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        <span class="arabic-text">لا توجد خدمات اليوم</span>
                        <br>
                        <small>Aucun service aujourd'hui</small>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($services as $service)
                            <div class="list-group-item list-group-item-action"
                                 onclick="showMovementDetails({{ $service->id }})"
                                 style="cursor: pointer;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>{{ $service->service_name ?? 'Service' }}</strong>
                                        <br>
                                        @if($service->service_type)
                                            <span class="badge bg-secondary">
                                                {{ App\Models\StockMovement::SERVICE_TYPES_SIMPLE[$service->service_type] ?? $service->service_type }}
                                            </span>
                                        @endif
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt"></i> {{ $service->service_destination }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-info">{{ $service->quantity }}</span>
                                        <br>
                                        <small>{{ $service->requester_name }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Résumé rapide -->
<div class="row mt-3">
    <div class="col-3">
        <div class="card bg-success bg-opacity-10">
            <div class="card-body py-2 px-3">
                <small class="text-muted d-block arabic-text">إجمالي الواردات</small>
                <small class="text-muted d-block">Total Entrées</small>
                <h5 class="mb-0 text-success">{{ $entries->sum('quantity') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-3">
        <div class="card bg-danger bg-opacity-10">
            <div class="card-body py-2 px-3">
                <small class="text-muted d-block arabic-text">إجمالي الصادرات</small>
                <small class="text-muted d-block">Total Sorties</small>
                <h5 class="mb-0 text-danger">{{ $exits->sum('quantity') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-3">
        <div class="card bg-info bg-opacity-10">
            <div class="card-body py-2 px-3">
                <small class="text-muted d-block arabic-text">عدد الخدمات</small>
                <small class="text-muted d-block">Nb Services</small>
                <h5 class="mb-0 text-info">{{ $services->count() }}</h5>
            </div>
        </div>
    </div>
    <div class="col-3">
        <div class="card bg-primary bg-opacity-10">
            <div class="card-body py-2 px-3">
                <small class="text-muted d-block arabic-text">المخزون النهائي</small>
                <small class="text-muted d-block">Stock Final</small>
                <h5 class="mb-0 text-primary">{{ $entries->sum('quantity') - $exits->sum('quantity') }}</h5>
            </div>
        </div>
    </div>
</div>
