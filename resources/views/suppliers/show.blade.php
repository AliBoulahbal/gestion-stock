@extends('layouts.app')

@section('title', 'تفاصيل المورد - ' . $supplier->name)

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-truck"></i>
                <span class="me-2">تفاصيل المورد</span>
                <small>{{ $supplier->name }}</small>
            </h4>
            <div>
                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i>
                    <span class="me-1">تعديل</span>
                </a>
                <a href="{{ route('suppliers.index') }}" class="btn btn-light">
                    <i class="bi bi-arrow-right"></i>
                    <span class="me-1">رجوع</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <span class="me-2">معلومات أساسية</span>
                                <small>معلومات أساسية</small>
                            </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 200px;">الكود</th>
                                    <td><strong>{{ $supplier->code }}</strong></td>
                                </tr>
                                <tr>
                                    <th>الاسم</th>
                                    <td>{{ $supplier->name }}</td>
                                </tr>
                                <tr>
                                    <th>شخص الاتصال</th>
                                    <td>{{ $supplier->contact_person ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>البريد الإلكتروني</th>
                                    <td>{{ $supplier->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>الهاتف</th>
                                    <td>{{ $supplier->phone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>الجوال</th>
                                    <td>{{ $supplier->mobile ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>المدينة</th>
                                    <td>{{ $supplier->city ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>العنوان</th>
                                    <td>{{ $supplier->address ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>الدولة</th>
                                    <td>{{ $supplier->country ?? 'الجزائر' }}</td>
                                </tr>
                                <tr>
                                    <th>الحالة</th>
                                    <td>
                                        @if($supplier->is_active)
                                            <span class="badge bg-success">نشط</span>
                                        @else
                                            <span class="badge bg-danger">غير نشط</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <span class="me-2">معلومات ضريبية</span>
                                <small>معلومات ضريبية</small>
                            </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 200px;">الرقم الضريبي</th>
                                    <td>{{ $supplier->tax_number ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>رقم التسجيل التجاري</th>
                                    <td>{{ $supplier->registration_number ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <span class="me-2">إحصائيات</span>
                                <small>إحصائيات</small>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border rounded p-3">
                                        <h3>{{ $supplier->products_count ?? 0 }}</h3>
                                        <small>المنتجات</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded p-3">
                                        <h3>{{ $supplier->movements_count ?? 0 }}</h3>
                                        <small>الحركات</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($supplier->notes)
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <span class="me-2">ملاحظات</span>
                                <small>ملاحظات</small>
                            </h5>
                        </div>
                        <div class="card-body">
                            {{ $supplier->notes }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- أزرار التبديل بين المنتجات والحركات -->
            <ul class="nav nav-tabs mt-4" id="supplierTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="products-tab" data-bs-toggle="tab"
                            data-bs-target="#products" type="button" role="tab">
                        <i class="bi bi-box"></i>
                        <span class="me-1">المنتجات</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="movements-tab" data-bs-toggle="tab"
                            data-bs-target="#movements" type="button" role="tab">
                        <i class="bi bi-arrow-left-right"></i>
                        <span class="me-1">الحركات</span>
                    </button>
                </li>
            </ul>

            <div class="tab-content p-3 border border-top-0 rounded-bottom" id="supplierTabsContent">
                <!-- تبويب المنتجات -->
                <div class="tab-pane fade show active" id="products" role="tabpanel">
                    @if($supplier->products->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>الرمز</th>
                                        <th>المنتج</th>
                                        <th>الفئة</th>
                                        <th>المخزون</th>
                                        <th>الوحدة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($supplier->products as $product)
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
                                        <td>
                                            <a href="{{ route('stock.show', $product) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted py-3">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            لا توجد منتجات لهذا المورد
                        </p>
                    @endif
                </div>

                <!-- تبويب الحركات -->
                <div class="tab-pane fade" id="movements" role="tabpanel">
                    @if($supplier->movements->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>المنتج</th>
                                        <th>النوع</th>
                                        <th>الكمية</th>
                                        <th>الوثيقة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($supplier->movements as $movement)
                                    <tr>
                                        <td>{{ $movement->movement_date->format('d/m/Y') }}</td>
                                        <td>{{ $movement->product->designation ?? '-' }}</td>
                                        <td>
                                            @if($movement->type == 'IN')
                                                <span class="badge bg-success">وارد</span>
                                            @else
                                                <span class="badge bg-danger">صادر</span>
                                            @endif
                                        </td>
                                        <td>{{ $movement->quantity }} {{ $movement->product->unit ?? '' }}</td>
                                        <td>{{ $movement->document_ref }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-info"
                                                    onclick="showMovementDetails({{ $movement->id }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted py-3">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            لا توجد حركات لهذا المورد
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showMovementDetails(movementId) {
    fetch(`/api/movements/${movementId}`)
        .then(response => response.json())
        .then(data => {
            let html = `
                <table class="table table-bordered">
                    <tr><th>المنتج:</th><td>${data.product?.designation || 'N/A'}</td></tr>
                    <tr><th>النوع:</th><td>${data.type == 'IN' ? 'وارد' : 'صادر'}</td></tr>
                    <tr><th>الكمية:</th><td>${data.quantity}</td></tr>
                    <tr><th>الوثيقة:</th><td>${data.document_ref || '-'}</td></tr>
                    <tr><th>التاريخ:</th><td>${data.movement_date}</td></tr>
                </table>
            `;

            Swal.fire({
                title: 'تفاصيل الحركة',
                html: html,
                icon: 'info',
                confirmButtonText: 'إغلاق'
            });
        });
}
</script>
@endsection
