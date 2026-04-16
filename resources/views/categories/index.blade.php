@extends('layouts.app')

@section('title', 'إدارة الفئات')

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-tags"></i>
                <span class="me-2">إدارة الفئات</span>
                <small>إدارة الفئات والفئات الفرعية</small>
            </h4>
            <div>
                <a href="{{ route('categories.create') }}" class="btn btn-light me-2">
                    <i class="bi bi-plus-circle"></i>
                    <span class="me-1">إضافة فئة</span>
                </a>
                <a href="{{ route('categories.export') }}" class="btn btn-outline-light">
                    <i class="bi bi-file-excel"></i>
                    <span class="me-1">تصدير</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- إحصائيات سريعة -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>إجمالي الفئات</h6>
                            <h3>{{ $categories->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>الفئات الرئيسية</h6>
                            <h3>{{ $categories->whereNull('parent_id')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>الفئات الفرعية</h6>
                            <h3>{{ $categories->whereNotNull('parent_id')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h6>الفئات النشطة</h6>
                            <h3>{{ $categories->where('is_active', true)->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول الفئات -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>الرابط</th>
                            <th>الوصف</th>
                            <th>الفئة الأم</th>
                            <th>المنتجات</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories->whereNull('parent_id') as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                @if($category->children->count() > 0)
                                    <span class="badge bg-secondary ms-2">{{ $category->children->count() }} فروع</span>
                                @endif
                            </td>
                            <td>{{ $category->slug }}</td>
                            <td>{{ Str::limit($category->description, 50) ?? '-' }}</td>
                            <td>
                                @if($category->parent)
                                    <span class="badge bg-secondary">{{ $category->parent->name }}</span>
                                @else
                                    <span class="badge bg-primary">فئة رئيسية</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $category->products_count ?? 0 }}</span>
                            </td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge bg-success">نشط</span>
                                @else
                                    <span class="badge bg-danger">غير نشط</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning" title="تعديل">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('categories.products', $category) }}" class="btn btn-info" title="عرض المنتجات">
                                        <i class="bi bi-box"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" title="حذف"
                                            onclick="confirmDelete('{{ route('categories.destroy', $category) }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- عرض الفئات الفرعية -->
                        @foreach($category->children as $child)
                        <tr class="table-light">
                            <td>{{ $child->id }}</td>
                            <td>
                                <span class="me-3">↳</span> {{ $child->name }}
                            </td>
                            <td>{{ $child->slug }}</td>
                            <td>{{ Str::limit($child->description, 50) ?? '-' }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $category->name }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $child->products_count ?? 0 }}</span>
                            </td>
                            <td>
                                @if($child->is_active)
                                    <span class="badge bg-success">نشط</span>
                                @else
                                    <span class="badge bg-danger">غير نشط</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('categories.edit', $child) }}" class="btn btn-warning" title="تعديل">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('categories.products', $child) }}" class="btn btn-info" title="عرض المنتجات">
                                        <i class="bi bi-box"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" title="حذف"
                                            onclick="confirmDelete('{{ route('categories.destroy', $child) }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                لا توجد فئات
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(url) {
    Swal.fire({
        title: 'تأكيد الحذف',
        text: 'هل أنت متأكد من حذف هذه الفئة؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            form.innerHTML = '@csrf @method("DELETE")';
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush
@endsection
