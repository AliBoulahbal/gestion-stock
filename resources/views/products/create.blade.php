@extends('layouts.app')

@section('title', 'منتج جديد')

@section('content')
<div class="container" dir="rtl">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">
                            <i class="bi bi-plus-circle me-2"></i> إضافة منتج جديد
                        </h3>
                        <a href="{{ route('stock.index') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-arrow-right"></i> رجوع للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST" id="productForm">
                        @csrf

                        <!-- المعلومات الرئيسية -->
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="designation" class="form-label fw-bold">
                                    التسمية <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-lg @error('designation') is-invalid @enderror"
                                       id="designation" name="designation" value="{{ old('designation') }}"
                                       placeholder="اسم المنتج..." autofocus required>
                                @error('designation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="sku" class="form-label fw-bold">
                                    الرمز / SKU <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('sku') is-invalid @enderror"
                                       id="sku" name="sku" value="{{ old('sku') }}"
                                       placeholder="REF-001" required>
                                <small class="text-muted">رمز تعريف فريد</small>
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- الفئة والمورد -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label fw-bold">الفئة</label>
                                <select class="form-select select2 @error('category_id') is-invalid @enderror"
                                        id="category_id" name="category_id">
                                    <option value="">-- اختر فئة --</option>
                                    @forelse($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @empty
                                        <option value="" disabled>لا توجد فئات متاحة</option>
                                    @endforelse
                                </select>
                                <small class="text-muted">
                                    <a href="{{ route('categories.create') }}" target="_blank">
                                        <i class="bi bi-plus-circle"></i> إنشاء فئة جديدة
                                    </a>
                                </small>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="supplier_id" class="form-label fw-bold">المورد</label>
                                <select class="form-select select2 @error('supplier_id') is-invalid @enderror"
                                        id="supplier_id" name="supplier_id">
                                    <option value="">-- اختر مورد --</option>
                                    @forelse($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @empty
                                        <option value="" disabled>لا يوجد موردين متاحين</option>
                                    @endforelse
                                </select>
                                <small class="text-muted">
                                    <a href="{{ route('suppliers.create') }}" target="_blank">
                                        <i class="bi bi-plus-circle"></i> إضافة مورد جديد
                                    </a>
                                </small>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- الوحدة والمخزون -->
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="unit" class="form-label fw-bold">
                                    الوحدة <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('unit') is-invalid @enderror"
                                        id="unit" name="unit" required>
                                    <option value="">-- اختر وحدة --</option>
                                    <option value="قطعة" {{ old('unit') == 'قطعة' ? 'selected' : '' }}>📦 قطعة</option>
                                    <option value="كغ" {{ old('unit') == 'كغ' ? 'selected' : '' }}>⚖️ كيلوغرام (كغ)</option>
                                    <option value="غ" {{ old('unit') == 'غ' ? 'selected' : '' }}>⚖️ غرام (غ)</option>
                                    <option value="لتر" {{ old('unit') == 'لتر' ? 'selected' : '' }}>💧 لتر (لتر)</option>
                                    <option value="مل" {{ old('unit') == 'مل' ? 'selected' : '' }}>💧 ميليلتر (مل)</option>
                                    <option value="متر" {{ old('unit') == 'متر' ? 'selected' : '' }}>📏 متر (م)</option>
                                    <option value="علبة" {{ old('unit') == 'علبة' ? 'selected' : '' }}>📦 علبة</option>
                                    <option value="كرتون" {{ old('unit') == 'كرتون' ? 'selected' : '' }}>📦 كرتون</option>
                                    <option value="بالة" {{ old('unit') == 'بالة' ? 'selected' : '' }}>📦 بالة</option>
                                    <option value="طرد" {{ old('unit') == 'طرد' ? 'selected' : '' }}>🔢 طرد</option>
                                </select>
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="min_stock" class="form-label fw-bold">
                                    الحد الأدنى للمخزون <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control @error('min_stock') is-invalid @enderror"
                                       id="min_stock" name="min_stock" value="{{ old('min_stock', 0) }}"
                                       min="0" required>
                                <small class="text-muted">تنبيه عندما يكون المخزون أقل أو يساوي هذه القيمة</small>
                                @error('min_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="location" class="form-label fw-bold">الموقع</label>
                                <input type="text" class="form-control" id="location"
                                       name="location" value="{{ old('location') }}"
                                       placeholder="A1-01، الرف 3، الطابق 2">
                                <small class="text-muted">اختياري - لتسهيل التخزين</small>
                            </div>
                        </div>

                        <!-- الماركة والفئة الفرعية -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="brand" class="form-label">العلامة التجارية</label>
                                <input type="text" class="form-control" id="brand"
                                       name="brand" value="{{ old('brand') }}"
                                       placeholder="مثال: Dell، HP، Samsung...">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="sub_category" class="form-label">الفئة الفرعية</label>
                                <input type="text" class="form-control" id="sub_category"
                                       name="sub_category" value="{{ old('sub_category') }}"
                                       placeholder="مثال: حواسيب، هواتف ذكية...">
                            </div>
                        </div>

                        <!-- الوصف -->
                        <div class="mb-3">
                            <label for="description" class="form-label">الوصف</label>
                            <textarea class="form-control" id="description"
                                      name="description" rows="3"
                                      placeholder="وصف مفصل للمنتج (خصائص، مواصفات...)">{{ old('description') }}</textarea>
                        </div>

                        <!-- الحالة -->
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active"
                                       name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <i class="bi bi-check-circle-fill text-success"></i> المنتج نشط
                                </label>
                                <small class="d-block text-muted">إلغاء التنشيط لإخفاء المنتج دون حذفه</small>
                            </div>
                        </div>

                        <hr>

                        <!-- أزرار الإجراء -->
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="reset" class="btn btn-outline-secondary" id="resetBtn">
                                <i class="bi bi-arrow-counterclockwise"></i> إعادة تعيين
                            </button>
                            <div>
                                <button type="submit" class="btn btn-primary btn-lg px-4" id="submitBtn">
                                    <i class="bi bi-save"></i> إنشاء المنتج
                                </button>
                                <a href="{{ route('stock.index') }}" class="btn btn-secondary btn-lg px-4">
                                    <i class="bi bi-x-circle"></i> إلغاء
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // تهيئة Select2
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'بحث...',
            allowClear: true,
            language: 'ar'
        });

        // إنشاء رمز تلقائي من التسمية
        $('#designation').on('keyup', function() {
            if ($('#sku').val() === '') {
                let value = $(this).val();
                if (value.length > 0) {
                    let sku = value.substring(0, 3).toUpperCase() + '-' + Math.floor(Math.random() * 10000);
                    $('#sku').val(sku);
                }
            }
        });

        // التحقق قبل الإرسال
        $('#productForm').on('submit', function(e) {
            const designation = $('#designation').val().trim();
            const sku = $('#sku').val().trim();
            const unit = $('#unit').val();

            if (!designation) {
                e.preventDefault();
                Swal.fire('خطأ', 'تسمية المنتج مطلوبة', 'error');
                return false;
            }

            if (!sku) {
                e.preventDefault();
                Swal.fire('خطأ', 'الرمز / SKU مطلوب', 'error');
                return false;
            }

            if (!unit) {
                e.preventDefault();
                Swal.fire('خطأ', 'الرجاء اختيار وحدة القياس', 'error');
                return false;
            }

            $('#submitBtn').html('<span class="spinner-border spinner-border-sm me-2"></span> جاري الإنشاء...');
            $('#submitBtn').prop('disabled', true);
        });

        // زر إعادة تعيين مع تأكيد
        $('#resetBtn').on('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'إعادة تعيين النموذج؟',
                text: 'سيتم فقدان جميع البيانات غير المحفوظة.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، إعادة تعيين',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#productForm')[0].reset();
                    $('.select2').val(null).trigger('change');
                    Swal.fire('تم', 'تم إعادة تعيين النموذج', 'success');
                }
            });
        });
    });
</script>
@endpush

@push('styles')
<style>
    [dir="rtl"] .form-check {
        padding-right: 2.5em;
        padding-left: 0;
    }
    [dir="rtl"] .form-check .form-check-input {
        float: right;
        margin-right: -2.5em;
        margin-left: 0;
    }
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
    }
</style>
@endpush
@endsection
