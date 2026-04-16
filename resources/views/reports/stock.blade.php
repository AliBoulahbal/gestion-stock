@extends('layouts.app')

@section('title', 'تقرير المخزون')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-box-seam me-2"></i> تقرير حالة المخزون
                </h3>
                <a href="{{ route('reports.stock', ['export' => 'pdf']) }}" class="btn btn-light" onclick="return confirm('هل تريد إنشاء تقرير PDF؟')">
                    <i class="bi bi-file-pdf text-danger"></i> تصدير PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- ملخص سريع -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6 class="card-title">إجمالي المنتجات</h6>
                            <h3 class="mb-0">{{ number_format($products->count() ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h6 class="card-title">منتجات المخزون المنخفض</h6>
                            <h3 class="mb-0">{{ number_format($products->filter->is_low_stock->count() ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6 class="card-title">إجمالي الوحدات</h6>
                            <h3 class="mb-0">{{ number_format($products->sum('current_stock') ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <h6 class="card-title">فئات المنتجات</h6>
                            <h3 class="mb-0">{{ number_format($products->pluck('category')->unique()->count() ?? 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول المخزون -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="stockTable" dir="rtl">
                    <thead class="table-dark">
                        <tr>
                            <th>الرمز</th>
                            <th>اسم المنتج</th>
                            <th>الفئة</th>
                            <th>الوحدة</th>
                            <th>المخزون الحالي</th>
                            <th>الحد الأدنى</th>
                            <th>الموقع</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products ?? [] as $product)
                        <tr class="{{ $product->is_low_stock ? 'table-warning' : '' }}">
                            <td><code>{{ $product->sku }}</code></td>
                            <td>
                                <strong>{{ $product->designation }}</strong>
                                @if($product->brand)
                                    <br><small class="text-muted">{{ $product->brand }}</small>
                                @endif
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ $product->unit }}</td>
                            <td class="{{ $product->is_low_stock ? 'text-danger fw-bold' : '' }}">
                                {{ number_format($product->current_stock) }}
                            </td>
                            <td>{{ number_format($product->min_stock) }}</td>
                            <td>{{ $product->location ?? '-' }}</td>
                            <td>
                                @if($product->is_low_stock)
                                    <span class="badge bg-warning text-dark">⚠️ مخزون منخفض</span>
                                @else
                                    <span class="badge bg-success">✅ متوفر</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1"></i>
                                <p class="mt-2">لا توجد منتجات</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-info">
                        <tr>
                            <th colspan="4" class="text-end">الإجمالي:</th>
                            <th class="text-end">{{ number_format($products->sum('current_stock') ?? 0) }}</th>
                            <th colspan="3"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if(isset($products) && method_exists($products, 'links'))
                <div class="mt-3 d-flex justify-content-center">
                    {{ $products->links() }}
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
    .table-warning {
        background-color: #fff3cd !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#stockTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json'
        },
        pageLength: 25,
        order: [[4, 'asc']],
        responsive: true
    });
});
</script>
@endpush
