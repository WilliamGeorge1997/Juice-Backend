@extends('common::layouts.master')

@section('css')
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin/css-rtl/plugins/extensions/ext-component-sweet-alerts.css">
@endsection

@section('content')
    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">اضافه خاصيه جديدة الي منتج {{ $product->title }} في الفرع {{ $branch->title }}</h4>
            </div>
            <div class="card-body">
                @if (count($addonsWithValues) > 0)
                    <form class="form form-horizontal"
                        action="{{ route('admin.branch.product.addon.store', ['branch' => $branch, 'product' => $product]) }}"
                        method="POST">
                        {{ csrf_field() }}
                        <div class="row">
                            @php $index = 0; @endphp
                            @foreach ($addonsWithValues as $both)
                                <div class="col-12 mb-3">
                                    <div class="divider divider-primary">
                                        <div class="divider-text">{{ $both['addon']->getTranslation('title', 'ar') }}</div>
                                    </div>

                                    <div class="row">
                                        @foreach ($both['values'] as $value)
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="card border">
                                                    <div class="card-body p-3">
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input addon-checkbox" type="checkbox"
                                                                value="{{ $value->id }}" id="value_{{ $value->id }}"
                                                                data-addon-id="{{ $both['addon']->id }}"
                                                                data-addon-value-id="{{ $value->id }}"
                                                                data-index="{{ $index }}">
                                                            <label class="form-check-label fw-bold"
                                                                for="value_{{ $value->id }}">
                                                                {{ $value->getTranslation('title', 'ar') }}
                                                            </label>
                                                        </div>

                                                        <div class="mb-1 row">
                                                            <div class="col-sm-4">
                                                                <label class="col-form-label small">السعر</label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group input-group-sm">
                                                                    <input type="text" class="form-control"
                                                                        value="{{ $value->price }}" readonly>
                                                                    <span class="input-group-text">جنية</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="mb-1 row">
                                                            <div class="col-sm-4">
                                                                <label class="col-form-label small">سعر الفرع
                                                                    <span class="text-danger">*</span></label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group input-group-sm">
                                                                    <input type="number" step="0.01" min="0"
                                                                        class="form-control branch-price"
                                                                        data-value-id="{{ $value->id }}"
                                                                        data-addon-id="{{ $both['addon']->id }}"
                                                                        placeholder="0.00" disabled required>
                                                                    <span class="input-group-text">جنية</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Hidden inputs for this addon value -->
                                                        <input type="hidden"
                                                            name="addon_values[{{ $index }}][addon_value_id]"
                                                            value="{{ $value->id }}" disabled>
                                                        <input type="hidden"
                                                            name="addon_values[{{ $index }}][addon_id]"
                                                            value="{{ $both['addon']->id }}" disabled>
                                                        <input type="hidden"
                                                            name="addon_values[{{ $index }}][price]"
                                                            class="price-hidden-input" data-value-id="{{ $value->id }}"
                                                            disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            @php $index++; @endphp
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-primary me-1" id="submit_btn" disabled>اضافة</button>
                                <a href="{{ route('admin.branch.product.addons', ['branch' => $branch, 'product' => $product]) }}"
                                    class="btn btn-outline-secondary">إلغاء</a>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-info">
                        <h4 class="alert-heading">لا توجد اضافات متاحة</h4>
                        <p class="mb-0">تم إضافة جميع اضافات هذا المنتج إلى الفرع بالفعل.</p>
                    </div>
                    <div class="col-sm-9 offset-sm-3">
                        <a href="{{ route('admin.branch.product.addons', ['branch' => $branch, 'product' => $product]) }}"
                            class="btn btn-primary">العودة للاضافات</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('') }}admin/vendors/js/extensions/sweetalert2.all.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.addon-checkbox').on('change', function() {
                const valueId = $(this).data('addon-value-id');
                const addonId = $(this).data('addon-id');
                const index = $(this).data('index');
                const isChecked = $(this).is(':checked');

                const priceInput = $(this).closest('.card-body').find('.branch-price');
                const hiddenInputs = $(this).closest('.card-body').find('input[type="hidden"]');
                const priceHiddenInput = $(this).closest('.card-body').find('.price-hidden-input');

                if (isChecked) {
                    // Enable the price input and hidden inputs for selected addon value
                    priceInput.prop('disabled', false).focus();
                    hiddenInputs.prop('disabled', false);
                    priceInput.removeClass('is-invalid');
                } else {
                    // Disable and clear the price input and hidden inputs for unselected addon value
                    priceInput.prop('disabled', true).val('').removeClass('is-invalid');
                    priceHiddenInput.val('');
                    hiddenInputs.prop('disabled', true);
                }

                // Check if any addon value is selected and has a valid price
                checkSubmitButton();
            });

            // Monitor price input changes
            $('.branch-price').on('input', function() {
                const price = $(this).val();
                const valueId = $(this).data('value-id');
                const priceHiddenInput = $(this).closest('.card-body').find('.price-hidden-input');

                // Update the hidden price input
                priceHiddenInput.val(price);

                checkSubmitButton();
            });

            function checkSubmitButton() {
                let hasValidSelection = false;

                $('.addon-checkbox:checked').each(function() {
                    const priceInput = $(this).closest('.card-body').find('.branch-price');
                    const price = priceInput.val();

                    if (price && parseFloat(price) >= 0) {
                        hasValidSelection = true;
                        priceInput.removeClass('is-invalid');
                    } else {
                        priceInput.addClass('is-invalid');
                    }
                });

                $('#submit_btn').prop('disabled', !hasValidSelection);
            }
        });
    </script>

    @if (session('error'))
        <script>
            Swal.fire({
                title: 'خطأ!',
                text: '{{ session('error') }}',
                icon: 'error',
                customClass: {
                    confirmButton: 'btn btn-danger'
                },
                buttonsStyling: false
            });
        </script>
    @endif
@endsection
