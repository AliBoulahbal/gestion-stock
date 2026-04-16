@extends('layouts.app')

@section('title', 'بطاقة المخزون - ' . $product->designation)

@section('content')
<div class="container-fluid" dir="rtl">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-box-seam me-2"></i>
            بطاقة المخزون: {{ $product->designation }}
        </h1>
        <div>
            <a href="{{ route('stock.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> تعديل
            </a>
        </div>
    </div>

    <!-- معلومات المنتج -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">الرمز / SKU</h6>
                    <h5 class="mb-0">{{ $product->sku }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">الفئة</h6>
                    <h5 class="mb-0">{{ $product->category->name ?? 'غير مصنف' }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">المورد</h6>
                    <h5 class="mb-0">{{ $product->supplier->name ?? 'غير محدد' }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">الموقع</h6>
                    <h5 class="mb-0">{{ $product->location ?? 'غير محدد' }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">الوحدة</h6>
                    <h5 class="mb-0">{{ $product->unit }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">المخزون الحالي</h6>
                    <h2 class="mb-0 {{ $product->is_low_stock ? 'text-danger' : 'text-success' }}">
                        {{ $product->current_stock }} {{ $product->unit }}
                    </h2>
                    <small>الحد الأدنى: {{ $product->min_stock }} {{ $product->unit }}</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-1">العلامة التجارية</h6>
                    <h5 class="mb-0">{{ $product->brand ?? '-' }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== نموذج إضافة حركة جديدة ========== -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>حركة جديدة</h5>
        </div>
        <div class="card-body">
            <!-- أزرار التبديل بين أنواع الحركات -->
            <ul class="nav nav-tabs mb-3" id="movementTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="stock-tab" data-bs-toggle="tab"
                            data-bs-target="#stock-movement" type="button" role="tab">
                        <i class="bi bi-box me-2"></i>حركة مخزون
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="service-tab" data-bs-toggle="tab"
                            data-bs-target="#service-movement" type="button" role="tab">
                        <i class="bi bi-gear me-2"></i>خدمة
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="movementTabContent">
                <!-- TAB 1: حركة مخزون -->
                <div class="tab-pane fade show active" id="stock-movement" role="tabpanel">
                    <form action="{{ route('stock.movement.store', $product) }}" method="POST">
                        @csrf
                        <input type="hidden" name="movement_type" value="stock">

                        <div class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label fw-bold">النوع</label>
                                <select name="type" class="form-select" required>
                                    <option value="IN">📥 وارد (+) - Entrée</option>
                                    <option value="OUT">📤 صادر (-) - Sortie</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">الكمية *</label>
                                <input type="number" name="quantity" class="form-control"
                                       placeholder="الكمية" required min="1" value="1">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">رقم الوثيقة *</label>
                                <input type="text" name="document_ref" class="form-control"
                                       placeholder="BL-001 / فاتورة رقم" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">التاريخ *</label>
                                <input type="date" name="movement_date" class="form-control"
                                       value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">الجهة (مورد/عميل)</label>
                                <input type="text" name="customer" class="form-control"
                                       placeholder="اسم المورد أو العميل">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">ملاحظات</label>
                                <input type="text" name="remarks" class="form-control"
                                       placeholder="ملاحظات إضافية">
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-plus-circle"></i> إضافة حركة
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- TAB 2: خدمة -->
                <div class="tab-pane fade" id="service-movement" role="tabpanel">
                    <form action="{{ route('stock.movement.store', $product) }}" method="POST">
                        @csrf
                        <input type="hidden" name="movement_type" value="service">
                        <input type="hidden" name="type" value="OUT">

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">اسم الخدمة *</label>
                                <input type="text" name="service_name" class="form-control"
                                       placeholder="مثال: صيانة، تركيب..." required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">الكمية *</label>
                                <input type="number" name="quantity" class="form-control"
                                       placeholder="الكمية" required min="1" value="1">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">رقم الوثيقة *</label>
                                <input type="text" name="document_ref" class="form-control"
                                       placeholder="رقم الأمر" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">التاريخ *</label>
                                <input type="date" name="movement_date" class="form-control"
                                       value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">العميل *</label>
                                <input type="text" name="customer" class="form-control"
                                       placeholder="اسم العميل" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">نوع الخدمة</label>
                                <select name="service_type" class="form-select">
                                    <option value="hebergement">🏨 إيواء - Hébergement</option>
                                    <option value="restauration">🍽️ تموين - Restauration</option>
                                    <option value="administration">📋 إداري - Administration</option>
                                    <option value="maintenance">🔧 صيانة - Maintenance</option>
                                    <option value="transport">🚚 نقل - Transport</option>
                                    <option value="nettoyage">🧹 تنظيف - Nettoyage</option>
                                    <option value="securite">🛡️ أمن - Sécurité</option>
                                    <option value="autre">📌 أخرى - Autre</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">جهة الخدمة</label>
                                <input type="text" name="service_destination" class="form-control"
                                       placeholder="مكان تقديم الخدمة">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">طالب الخدمة</label>
                                <input type="text" name="requester_name" class="form-control"
                                       placeholder="اسم الشخص الطالب">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">الموافق على الخدمة</label>
                                <input type="text" name="approved_by" class="form-control"
                                       placeholder="اسم الموافق">
                            </div>

                            <div class="col-12">
                                <label class="form-label">وصف الخدمة</label>
                                <textarea name="service_description" class="form-control"
                                          rows="2" placeholder="وصف تفصيلي للخدمة"></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label">ملاحظات</label>
                                <input type="text" name="remarks" class="form-control"
                                       placeholder="ملاحظات إضافية">
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> إضافة خدمة
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== سجل الحركات ========== -->
    <div class="card">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>سجل الحركات</h5>
            <button class="btn btn-sm btn-light" onclick="window.print()">
                <i class="bi bi-printer"></i> طباعة
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="movementsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>الوثيقة</th>
                            <th>الجهة</th>
                            <th>الكمية</th>
                            <th>الوحدة</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalIn = 0;
                            $totalOut = 0;
                        @endphp

                        @forelse($product->movements as $movement)
                            @php
                                if($movement->type == 'IN') $totalIn += $movement->quantity;
                                else $totalOut += $movement->quantity;
                            @endphp
                            <tr>
                                <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($movement->movement_type == 'service')
                                        <span class="badge bg-info">خدمة</span>
                                    @endif
                                    @if($movement->type == 'IN')
                                        <span class="badge bg-success">وارد</span>
                                    @else
                                        <span class="badge bg-danger">صادر</span>
                                    @endif
                                    @if($movement->service_name)
                                        <br><small>{{ $movement->service_name }}</small>
                                    @endif
                                </td>
                                <td>{{ $movement->document_ref }}</td>
                                <td>{{ $movement->supplier->name ?? $movement->customer ?? '-' }}</td>
                                <td>{{ number_format($movement->quantity) }} {{ $product->unit }}</td>
                                <td>{{ $product->unit }}</td>
                                <td>{{ $movement->remarks ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">لا توجد حركات</td></tr>
                        @endforelse
                    </tbody>
                    @if($product->movements->count() > 0)
                    <tfoot class="table-secondary">
                        <tr>
                            <th colspan="4" class="text-end">الإجمالي:</th>
                            <th class="text-center text-success">وارد: {{ $totalIn }}</th>
                            <th class="text-center text-danger">صادر: {{ $totalOut }}</th>
                            <th></th>
                        </tr>
                        <tr class="table-primary">
                            <th colspan="6" class="text-end">المخزون الحالي:</th>
                            <th class="text-start">
                                <span class="fs-5 fw-bold">{{ $product->current_stock }} {{ $product->unit }}</span>
                                @if($product->is_low_stock)
                                    <span class="badge bg-warning ms-2">⚠️ مخزون منخفض</span>
                                @endif
                            </th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    [dir="rtl"] .table th, [dir="rtl"] .table td {
        text-align: center;
        vertical-align: middle;
    }
    .nav-tabs .nav-link {
        color: #1e3c72;
        font-weight: 500;
    }
    .nav-tabs .nav-link.active {
        color: #0d6efd;
        border-bottom: 2px solid #0d6efd;
    }
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    $('#movementsTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json'
        },
        pageLength: 25,
        order: [[0, 'desc']]
    });
});
</script>
@endpush
