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
                @if (count($availableAttributes) > 0)
                    <form class="form form-horizontal"
                        action="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/attributes') }}"
                        method="POST">
                        {{ csrf_field() }}

                        <div class="row">
                            @foreach ($availableAttributes as $availableAttribute)
                                <div class="col-12 mb-3">
                                    <div class="divider divider-primary">
                                        <div class="divider-text">{{ $availableAttribute['attribute']->title }}</div>
                                    </div>

                                    <div class="row">
                                        @foreach ($availableAttribute['values'] as $value)
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="card border">
                                                    <div class="card-body p-3">
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input attribute-radio" type="radio"
                                                                name="product_attribute_value_id"
                                                                value="{{ $value->id }}" id="value_{{ $value->id }}">
                                                            <label class="form-check-label fw-bold"
                                                                for="value_{{ $value->id }}">
                                                                {{ $value->attribute_value }}
                                                            </label>
                                                        </div>

                                                        <div class="mb-1 row">
                                                            <div class="col-sm-4">
                                                                <label class="col-form-label small">السعر الأساسي</label>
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
                                                                <label class="col-form-label small">سعر الفرع <span
                                                                        class="text-danger">*</span></label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group input-group-sm">
                                                                    <input type="number" step="0.01" min="0"
                                                                        class="form-control branch-price"
                                                                        name="prices[{{ $value->id }}]"
                                                                        placeholder="0.00" disabled required>
                                                                    <span class="input-group-text">جنية</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            <input type="hidden" name="price" id="selected_price">

                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-primary me-1" id="submit_btn" disabled>اضافة</button>
                                <a href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/attributes') }}"
                                    class="btn btn-outline-secondary">إلغاء</a>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-info">
                        <h4 class="alert-heading">لا توجد خصائص متاحة</h4>
                        <p class="mb-0">تم إضافة جميع خصائص هذا المنتج إلى الفرع بالفعل.</p>
                    </div>
                    <div class="col-sm-9 offset-sm-3">
                        <a href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/attributes') }}"
                            class="btn btn-primary">العودة للخصائص</a>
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
            $('.attribute-radio').on('change', function() {
                // Disable all price inputs first
                $('.branch-price').prop('disabled', true).val('').removeClass('is-invalid');
                $('#submit_btn').prop('disabled', true);

                if ($(this).is(':checked')) {
                    // Enable the price input for selected attribute value
                    const valueId = $(this).val();
                    const priceInput = $('input[name="prices[' + valueId + ']"]');
                    priceInput.prop('disabled', false).focus();

                    // Enable submit when price is entered
                    priceInput.on('input', function() {
                        const price = $(this).val();
                        if (price && price >= 0) {
                            $('#selected_price').val(price);
                            $('#submit_btn').prop('disabled', false);
                            $(this).removeClass('is-invalid');
                        } else {
                            $('#submit_btn').prop('disabled', true);
                            $(this).addClass('is-invalid');
                        }
                    });
                }
            });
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
