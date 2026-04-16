@extends('layouts.app')

@section('title', 'منتجات الفئة - ' . $category->name)

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-box"></i>
                <span class="me-2">منتجات الفئة</span>
                <small>{{ $category->name }}</small>
            </h4>
            <a href="{{ route('categories.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-right"></i>
                <span class="me-1">رجوع</span>
            </a>
        </div>
        <div class="card-body">
            <!-- إحصائيات الفئة -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">إجمالي المنتجات</h5>
                            <h2>{{ $products->total() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">مخزون منخفض</h5>
                            <h2>{{ $products->filter(function($p) { return $p->is_low_stock; })->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <h5 class="card-title">إجمالي الوحدات</h5>
                            <h2>{{ $products->sum('current_stock') }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول المنتجات -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>الرمز</th>
                            <th>المنتج</th>
                            <th>العلامة التجارية</th>
                            <th>المخزون الحالي</th>
                            <th>الوحدة</th>
                            <th>الحد الأدنى</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->designation }}</td>
                            <td>{{ $product->brand ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $product->is_low_stock ? 'danger' : 'success' }}">
                                    {{ $product->current_stock }}
                                </span>
                            </td>
                            <td>{{ $product->unit }}</td>
                            <td>{{ $product->min_stock }}</td>
                            <td>
                                <a href="{{ route('stock.show', $product) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                لا توجد منتجات في هذه الفئة
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- الترقيم -->
            <div class="mt-3 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
