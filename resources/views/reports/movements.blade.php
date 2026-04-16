@extends('layouts.app')

@section('title', 'تقارير الحركات')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-arrow-left-right me-2"></i> تقرير حركات المخزون
                </h3>
                <a href="{{ route('reports.movements', ['export' => 'pdf'] + request()->all()) }}" class="btn btn-light" onclick="return confirm('هل تريد إنشاء تقرير PDF؟')">
                    <i class="bi bi-file-pdf text-danger"></i> تصدير PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- فلتر البحث -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5><i class="bi bi-funnel me-2"></i> الفلاتر</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('reports.movements') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">من تاريخ</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to" class="form-label">إلى تاريخ</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="product_id" class="form-label">المنتج</label>
                            <select class="form-select select2" id="product_id" name="product_id">
                                <option value="">جميع المنتجات</option>
                                @foreach($products ?? [] as $p)
                                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->sku }} - {{ $p->designation }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> بحث
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- جدول الحركات -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="movementsTable" dir="rtl">
                    <thead class="table-dark">
                        <tr>
                            <th>التاريخ</th>
                            <th>الوثيقة</th>
                            <th>المنتج</th>
                            <th>النوع</th>
                            <th>الكمية</th>
                            <th>الجهة</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements ?? [] as $movement)
                        <tr>
                            <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                            <td>{{ $movement->document_ref }}</td>
                            <td>
                                <a href="{{ route('stock.show', $movement->product) }}">
                                    {{ $movement->product->designation }}
                                </a>
                            </td>
                            <td>
                                @if($movement->type == 'IN')
                                    <span class="badge bg-success">وارد</span>
                                @else
                                    <span class="badge bg-danger">صادر</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <span class="fw-bold">{{ number_format($movement->quantity) }}</span>
                                <small class="text-muted">{{ $movement->product->unit }}</small>
                            </td>
                            <td>{{ $movement->supplier ?? $movement->customer ?? '-' }}</td>
                            <td>{{ $movement->remarks ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1"></i>
                                <p class="mt-2">لا توجد حركات</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if(isset($movements) && count($movements) > 0)
                    <tfoot class="table-info">
                        <tr>
                            <th colspan="4" class="text-end">المجموع:</th>
                            <th class="text-end">{{ number_format($movements->sum('quantity')) }}</th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>

            @if(isset($movements) && method_exists($movements, 'links'))
                <div class="mt-3 d-flex justify-content-center">
                    {{ $movements->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<style>
    [dir="rtl"] th, [dir="rtl"] td {
        text-align: right;
    }
    [dir="rtl"] .text-end {
        text-align: left !important;
    }
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'بحث...',
        language: 'ar'
    });

    $('#movementsTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json'
        },
        pageLength: 25,
        order: [[0, 'desc']],
        searching: true,
        paging: true,
        responsive: true
    });
});
</script>
@endpush
