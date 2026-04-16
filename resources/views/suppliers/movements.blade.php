@extends('layouts.app')

@section('title', 'حركات المورد - ' . $supplier->name)

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-arrow-left-right"></i>
                <span class="me-2">حركات المورد</span>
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
                            <th>التاريخ</th>
                            <th>المنتج</th>
                            <th>النوع</th>
                            <th>الكمية</th>
                            <th>الوثيقة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $movement)
                        <tr>
                            <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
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
                                <button class="btn btn-sm btn-info" onclick="showMovementDetails({{ $movement->id }})">
                                    <i class="bi bi-eye"></i> عرض
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                لا توجد حركات لهذا المورد
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
                    <tr><th>الكمية:</th><td>${data.quantity} ${data.product?.unit || ''}</td></tr>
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
