@extends('layouts.app')

@section('title', 'لوحة التحكم - إدارة المخزون')

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">
                <i class="bi bi-speedometer2 me-2"></i>
                لوحة التحكم
            </h1>
        </div>
    </div>

    <!-- البطاقات الإحصائية -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card stat-card border-left-primary h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">إجمالي المنتجات</h6>
                            <h3 class="mb-0">{{ number_format($stats['total_products']) }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-box fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card stat-card border-left-warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">تنبيهات المخزون المنخفض</h6>
                            <h3 class="mb-0 {{ $stats['low_stock_alerts'] > 0 ? 'text-warning' : '' }}">
                                {{ number_format($stats['low_stock_alerts']) }}
                            </h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-exclamation-triangle fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card stat-card border-left-success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">حركات اليوم</h6>
                            <h3 class="mb-0">{{ number_format($stats['movements_today']) }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-arrow-left-right fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card stat-card border-left-info h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">الموردين النشطين</h6>
                            <h3 class="mb-0">{{ number_format($stats['active_suppliers']) }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-truck fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- الواردات والصادرات اليوم -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-arrow-down-circle text-success me-2"></i>الواردات اليوم</h5>
                </div>
                <div class="card-body p-0">
                    @if($dailyEntries->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>المنتج</th>
                                        <th>الكمية</th>
                                        <th>الوثيقة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dailyEntries as $entry)
                                    <tr>
                                        <td>{{ $entry->product->designation ?? 'N/A' }}</td>
                                        <td><span class="badge bg-success">{{ $entry->quantity }}</span></td>
                                        <td>{{ $entry->document_ref }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1"></i>
                            <p class="mb-0 mt-2">لا توجد واردات اليوم</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-arrow-up-circle text-danger me-2"></i>الصادرات اليوم</h5>
                </div>
                <div class="card-body p-0">
                    @if($dailyExits->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>المنتج</th>
                                        <th>الكمية</th>
                                        <th>الجهة المستفيدة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dailyExits as $exit)
                                    <tr>
                                        <td>{{ $exit->product->designation ?? 'N/A' }}</td>
                                        <td><span class="badge bg-danger">{{ $exit->quantity }}</span></td>
                                        <td>{{ $exit->customer ?? $exit->service_destination ?? 'N/A' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1"></i>
                            <p class="mb-0 mt-2">لا توجد صادرات اليوم</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- المنتجات منخفضة المخزون -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle text-warning me-2"></i>المنتجات منخفضة المخزون</h5>
                </div>
                <div class="card-body p-0">
                    @if($alerts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>الرمز</th>
                                        <th>المنتج</th>
                                        <th>المخزون الحالي</th>
                                        <th>الحد الأدنى</th>
                                        <th>الوحدة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($alerts as $alert)
                                    <tr>
                                        <td>{{ $alert->product->sku ?? 'N/A' }}</td>
                                        <td>{{ $alert->product->designation ?? 'N/A' }}</td>
                                        <td><span class="badge bg-danger">{{ $alert->product->current_stock ?? 0 }}</span></td>
                                        <td>{{ $alert->product->min_stock ?? 0 }}</td>
                                        <td>{{ $alert->product->unit ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('stock.show', $alert->product) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> عرض
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                            <p class="mb-0 mt-2">لا توجد منتجات منخفضة المخزون</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    [dir="rtl"] .me-2 {
        margin-right: 0 !important;
        margin-left: 0.5rem !important;
    }
    [dir="rtl"] .ms-2 {
        margin-left: 0 !important;
        margin-right: 0.5rem !important;
    }
    [dir="rtl"] .text-start {
        text-align: right !important;
    }
    [dir="rtl"] .text-end {
        text-align: left !important;
    }
</style>
@endpush
