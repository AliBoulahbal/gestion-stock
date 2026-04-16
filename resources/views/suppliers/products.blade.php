@extends('layouts.app')

@section('title', 'منتجات المورد - ' . $supplier->name)

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-box"></i>
                <span class="me-2">منتجات المورد</span>
                <small>{{ $supplier->name }}</small>
            </h4>
            <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-light">
                <i class="bi bi-arrow-right"></i>
                <span class="me-1">رجوع</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>الرمز</th>
                            <th>المنتج</th>
                            <th>الفئة</th>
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
                            <td>{{ $product->category->name ?? '-' }}</td>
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
                                لا توجد منتجات لهذا المورد
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
