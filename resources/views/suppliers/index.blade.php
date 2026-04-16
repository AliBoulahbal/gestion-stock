@extends('layouts.app')

@section('title', 'إدارة الموردين')

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-truck"></i>
                <span class="me-2">إدارة الموردين</span>
                <small>إدارة الموردين</small>
            </h4>
            <a href="{{ route('suppliers.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle"></i>
                <span class="me-1">إضافة مورد</span>
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- شريط البحث -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form action="{{ route('suppliers.index') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control ms-2"
                               placeholder="بحث بالاسم، الكود، البريد..."
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
                <div class="col-md-6 text-start">
                    <a href="{{ route('suppliers.export') }}" class="btn btn-success">
                        <i class="bi bi-file-excel"></i> تصدير
                    </a>
                </div>
            </div>

            <!-- جدول الموردين -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>الكود</th>
                            <th>الاسم</th>
                            <th>شخص الاتصال</th>
                            <th>الهاتف</th>
                            <th>البريد الإلكتروني</th>
                            <th>المدينة</th>
                            <th>المنتجات</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->id }}</td>
                            <td><strong>{{ $supplier->code }}</strong></td>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->contact_person ?? '-' }}</td>
                            <td>{{ $supplier->phone ?? $supplier->mobile ?? '-' }}</td>
                            <td>{{ $supplier->email ?? '-' }}</td>
                            <td>{{ $supplier->city ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $supplier->products_count ?? 0 }}</span>
                            </td>
                            <td>
                                @if($supplier->is_active)
                                    <span class="badge bg-success">نشط</span>
                                @else
                                    <span class="badge bg-danger">غير نشط</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-info" title="عرض">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning" title="تعديل">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-success" title="المنتجات"
                                            onclick="window.location.href='{{ route('suppliers.products', $supplier) }}'">
                                        <i class="bi bi-box"></i>
                                    </button>
                                    <button type="button" class="btn btn-secondary" title="الحركات"
                                            onclick="window.location.href='{{ route('suppliers.movements', $supplier) }}'">
                                        <i class="bi bi-arrow-left-right"></i>
                                    </button>
                                    <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="حذف"
                                                onclick="return confirm('هل أنت متأكد من حذف هذا المورد؟')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                لا يوجد موردين
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- الترقيم -->
            @if(isset($suppliers) && method_exists($suppliers, 'links'))
                <div class="mt-3 d-flex justify-content-center">
                    {{ $suppliers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
