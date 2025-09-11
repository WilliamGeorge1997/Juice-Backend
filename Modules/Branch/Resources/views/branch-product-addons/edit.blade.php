@extends('common::layouts.master')

@section('content')
    <div class="content-header row">
        <div class="content-header-left col-12 mb-2">
            <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-start mb-0">تعديل اسعار الاضافة
                        {{ $addon->getTranslations('title')['ar'] }}</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('admin/branchs') }}">الفروع</a></li>
                            <li class="breadcrumb-item">{{ $branch->getTranslations('title')['ar'] }}</li>
                            <li class="breadcrumb-item"><a
                                    href="{{ url('admin/branchs/' . $branch->id . '/products') }}">المنتجات</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/addons') }}">اضافات
                                    {{ $product->getTranslations('title')['ar'] }}</a></li>
                            <li class="breadcrumb-item active">تعديل</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">تعديل اسعار الاضافة</h4>
                </div>
                <div class="card-body">
                    <form
                        action="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/addons/' . $addon->id) }}"
                        method="POST" id="editAddonForm">
                        @csrf
                        @method('PUT')

                        <!-- Addon Info Card -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card bg-light border shadow-sm">
                                    <div class="card-body py-3 px-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-light-primary me-3" style="width: 45px; height: 45px;">
                                                <i data-feather="tag" class=""></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0">{{ $addon->getTranslations('title')['ar'] }}</h4>
                                                <span class="text-muted ">اسم الاضافة</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Addon Values Cards Grid -->
                        <div class="row mb-4" id="addonValuesContainer">
                            @foreach ($addonValues as $index => $addonValue)
                                <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3 mb-3 addon-value-card"
                                    data-addon-value-id="{{ $addonValue->id }}">
                                    <div class="card border shadow-sm h-100" style="min-height: 350px;">
                                        <!-- Delete Button -->
                                        <div class="position-absolute" style="top: 10px; right: 10px; z-index: 5;">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger rounded-circle delete-addon-value"
                                                data-addon-value-id="{{ $addonValue->id }}"
                                                title="حذف قيمة الاضافة"
                                                style="width: 32px; height: 32px; padding: 0;">
                                                <i data-feather="x" style="width: 18px; height: 18px;"></i>
                                            </button>
                                        </div>

                                        <!-- Card Content -->
                                        <div class="card-body p-1 d-flex flex-column h-100">
                                            <!-- Image/Icon Section -->
                                            <div class="text-center mb-2">
                                                @if ($addonValue->addonValue->image)
                                                    <img src="{{ $addonValue->addonValue->image }}"
                                                        alt="{{ $addonValue->addonValue->getTranslations('title')['ar'] }}"
                                                        class="img-fluid rounded border"
                                                        style="width: 70px; height: 70px; object-fit: cover;"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <div class="avatar bg-light-info mx-auto border"
                                                        style="width: 70px; height: 70px; display: none;">
                                                        <i data-feather="plus-circle" class=""></i>
                                                    </div>
                                                @else
                                                    <div class="avatar bg-light-info mx-auto border"
                                                        style="width: 70px; height: 70px;">
                                                        <i data-feather="plus-circle" class=""></i>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Title -->
                                            <div class="text-center">
                                                <h5 class="mb-0 fw-bold"
                                                    title="{{ $addonValue->addonValue->getTranslations('title')['ar'] }}">
                                                    {{ Str::limit($addonValue->addonValue->getTranslations('title')['ar'], 20) }}
                                                </h5>
                                            </div>

                                            <!-- Form Fields -->
                                            <div class="mt-auto">
                                                <!-- Addon Value Name -->
                                                <div class="mb-1">
                                                    <label class="form-label mb-2 fw-bold ">القيمة</label>
                                                    <input type="text" class="form-control bg-light border "
                                                        value="{{ $addonValue->addonValue->getTranslations('title')['ar'] }}"
                                                        readonly style="font-size: 14px;">
                                                </div>

                                                <!-- Base Price -->
                                                <div class="mb-3">
                                                    <label class="form-label mb-2 fw-bold ">السعر
                                                        الأساسي</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control bg-light border "
                                                            value="{{ $addonValue->price }}" readonly
                                                            style="font-size: 14px;">
                                                        <span class="input-group-text border "
                                                            style="font-size: 14px;">ريال</span>
                                                    </div>
                                                </div>

                                                <!-- Branch Price -->
                                                <div class="mb-0">
                                                    <label class="form-label mb-2 fw-bold text-primary ">سعر
                                                        الفرع *</label>
                                                    <div class="input-group">
                                                        <input type="number" step="0.01" min="0"
                                                            name="prices[{{ $addonValue->id }}]"
                                                            class="form-control border-primary  @error('prices.' . $addonValue->id) is-invalid @enderror"
                                                            value="{{ old('prices.' . $addonValue->id, $addonValue->price) }}"
                                                            required style="font-size: 14px;">
                                                        <span class="input-group-text border-primary bg-primary text-white "
                                                            style="font-size: 14px;">ريال</span>
                                                        <input type="hidden" name="addon_value_ids[{{ $addonValue->id }}]"
                                                            value="{{ $addonValue->addon_value_id }}">
                                                    </div>
                                                    @error('prices.' . $addonValue->id)
                                                        <div class="invalid-feedback ">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/addons') }}"
                                        class="btn btn-outline-secondary">
                                        <i data-feather="arrow-right" class="me-1 "></i>
                                        إلغاء
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i data-feather="save" class="me-1 "></i>
                                        حفظ التعديلات
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header py-3">
                    <h5 class="modal-title">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="text-center">
                        <div class="avatar bg-light-danger mx-auto mb-3" style="width: 50px; height: 50px;">
                            <i data-feather="alert-triangle" class="font-large-1 text-danger"></i>
                        </div>
                        <h5>هل أنت متأكد من حذف قيمة الاضافة؟</h5>
                        <p class="text-muted ">لا يمكن التراجع عن هذا الإجراء</p>
                    </div>
                </div>
                <div class="modal-footer py-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">حذف</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            console.log('Document ready, initializing delete functionality');

            // Initialize feather icons
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }

            let deleteAddonValueId = null;
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));

            // Use event delegation to handle dynamically generated buttons
            $(document).on('click', '.delete-addon-value', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Delete button clicked via delegation');

                deleteAddonValueId = $(this).data('addon-value-id');
                console.log('Addon value ID to delete:', deleteAddonValueId);

                deleteModal.show();
            });

            // Handle confirm delete
            $('#confirmDelete').on('click', function() {
                console.log('Confirm delete clicked');
                if (deleteAddonValueId) {
                    console.log('Creating form to delete addon value:', deleteAddonValueId);

                    // Create a form to submit the delete request
                    const form = $('<form>', {
                        method: 'POST',
                        action: `{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/addons/' . $addon->id . '/values') }}/${deleteAddonValueId}`
                    });

                    // Add CSRF token
                    form.append($('<input>', {
                        type: 'hidden',
                        name: '_token',
                        value: '{{ csrf_token() }}'
                    }));

                    // Add DELETE method
                    form.append($('<input>', {
                        type: 'hidden',
                        name: '_method',
                        value: 'DELETE'
                    }));

                    $('body').append(form);
                    console.log('Submitting form to:', form.attr('action'));
                    form.submit();
                }
                deleteModal.hide();
            });
        });
    </script>
@endpush
