@extends('layouts.app')

@section('title', 'حركات المخزون')

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-arrow-left-right me-2"></i>
                سجل الحركات
            </h4>
            <a href="{{ route('stock.index') }}" class="btn btn-light">
                <i class="bi bi-box"></i>
                <span class="me-1">المنتجات</span>
            </a>
        </div>
        <div class="card-body">
            <!-- فلتر البحث -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>فلتر البحث</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('stock.movements') }}" method="GET" class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">من تاريخ</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">إلى تاريخ</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">نوع الحركة</label>
                            <select name="type" class="form-select">
                                <option value="">الكل</option>
                                <option value="IN" {{ request('type') == 'IN' ? 'selected' : '' }}>وارد</option>
                                <option value="OUT" {{ request('type') == 'OUT' ? 'selected' : '' }}>صادر</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">المنتج</label>
                            <select name="product_id" class="form-select select2">
                                <option value="">جميع المنتجات</option>
                                @foreach($products ?? [] as $p)
                                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->sku }} - {{ $p->designation }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">بحث</label>
                            <input type="text" name="search" class="form-control"
                                   placeholder="رقم الوثيقة، العميل..." value="{{ request('search') }}">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> بحث
                            </button>
                            <a href="{{ route('stock.movements') }}" class="btn btn-secondary">
                                <i class="bi bi-eraser"></i> إلغاء الفلتر
                            </a>
                            <a href="{{ route('stock.movements.export') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success float-start">
                                <i class="bi bi-file-excel"></i> تصدير CSV
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- إحصائيات سريعة -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>إجمالي الواردات</h6>
                            <h3>{{ number_format($stats['total_in'] ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h6>إجمالي الصادرات</h6>
                            <h3>{{ number_format($stats['total_out'] ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>عدد الخدمات</h6>
                            <h3>{{ number_format($stats['total_services'] ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <h6>إجمالي الحركات</h6>
                            <h3>{{ number_format($movements->total() ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول الحركات -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="movementsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>التاريخ</th>
                            <th>المنتج</th>
                            <th>النوع</th>
                            <th>الكمية</th>
                            <th>الوحدة</th>
                            <th>الوثيقة</th>
                            <th>الجهة</th>
                            <th>ملاحظات</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $movement)
                        <tr>
                            <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                            <td>
                                <!-- ✅ LIEN VERS LA PAGE DU PRODUIT POUR AJOUTER UNE SORTIE/ENTRÉE -->
                                <a href="{{ route('stock.show', $movement->product) }}" class="text-decoration-none fw-bold">
                                    {{ $movement->product->designation }}
                                    <i class="bi bi-box-arrow-up-right small text-primary"></i>
                                </a>
                                <br>
                                <small class="text-muted">{{ $movement->product->sku }}</small>
                            </td>
                            <td>
                                @if($movement->type == 'IN')
                                    <span class="badge bg-success">وارد</span>
                                @else
                                    <span class="badge bg-danger">صادر</span>
                                @endif
                                @if($movement->movement_type == 'service')
                                    <span class="badge bg-info">خدمة</span>
                                @endif
                            </td>
                            <td>{{ number_format($movement->quantity) }}</td>
                            <td>{{ $movement->product->unit }}</td>
                            <td>{{ $movement->document_ref }}</td>
                            <td>{{ $movement->supplier->name ?? $movement->customer ?? '-' }}</td>
                            <td>{{ Str::limit($movement->remarks, 50) ?? '-' }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <!-- ✅ Bouton pour aller directement à la page du produit -->
                                    <a href="{{ route('stock.show', $movement->product) }}"
                                       class="btn btn-outline-primary"
                                       title="إضافة حركة للمنتج">
                                        <i class="bi bi-plus-circle"></i>
                                    </a>
                                    @if($movement->movement_type == 'service')
                                        <button type="button" class="btn btn-outline-info"
                                                onclick="showMovementDetails({{ $movement->id }})"
                                                title="تفاصيل الخدمة">
                                            <i class="bi bi-info-circle"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1"></i>
                                <p class="mb-0 mt-2">لا توجد حركات</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3 d-flex justify-content-center">
                {{ $movements->appends(request()->query())->links() }}
            </div>

            <!-- معلومات إضافية -->
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle me-2"></i>
                <strong>ملاحظة:</strong> انقر على اسم المنتج أو زر <i class="bi bi-plus-circle"></i>
                لإضافة حركة جديدة (وارد/صادر) لهذا المنتج.
            </div>
        </div>
    </div>
</div>

<!-- Modal pour afficher les détails du service -->
<div class="modal fade" id="movementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">تفاصيل الخدمة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="movementModalBody">
                <!-- Contenu chargé dynamiquement -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialisation de Select2
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'بحث...',
            language: 'ar'
        });

        // Initialisation de DataTable
        $('#movementsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json'
            },
            pageLength: 25,
            order: [[0, 'desc']],
            searching: false, // Désactiver la recherche intégrée car on a déjà un filtre
            paging: false, // Désactiver car on utilise la pagination Laravel
            info: false
        });
    });

    // Fonction pour afficher les détails d'un mouvement (service)
    function showMovementDetails(movementId) {
        fetch(`/api/movements/${movementId}`)
            .then(response => response.json())
            .then(data => {
                const modalBody = document.getElementById('movementModalBody');
                modalBody.innerHTML = `
                    <table class="table table-bordered">
                        <tr>
                            <th class="bg-light">التاريخ:</th>
                            <td>${moment(data.movement_date).format('DD/MM/YYYY HH:mm')}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">المنتج:</th>
                            <td>${data.product?.designation || 'N/A'}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">اسم الخدمة:</th>
                            <td>${data.service_name || '-'}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">نوع الخدمة:</th>
                            <td>${data.service_type || '-'}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">جهة الخدمة:</th>
                            <td>${data.service_destination || '-'}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">طالب الخدمة:</th>
                            <td>${data.requester_name || '-'}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">الموافق:</th>
                            <td>${data.approved_by || '-'}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">الكمية:</th>
                            <td>${data.quantity}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">الوثيقة:</th>
                            <td>${data.document_ref || '-'}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">العميل:</th>
                            <td>${data.customer || '-'}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">ملاحظات:</th>
                            <td>${data.remarks || '-'}</td>
                        </tr>
                    </table>
                `;
                const modal = new bootstrap.Modal(document.getElementById('movementModal'));
                modal.show();
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire('خطأ', 'حدث خطأ أثناء تحميل التفاصيل', 'error');
            });
    }
</script>
@endpush

@push('styles')
<style>
    [dir="rtl"] .table th, [dir="rtl"] .table td {
        text-align: center;
        vertical-align: middle;
    }
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
    }
    .float-start {
        float: left !important;
    }
    @media (max-width: 768px) {
        .float-start {
            float: none !important;
            display: inline-block;
            margin-top: 10px;
        }
    }
</style>
@endpush
@endsection
