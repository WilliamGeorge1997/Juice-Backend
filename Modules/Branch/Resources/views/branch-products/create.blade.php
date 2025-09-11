@extends('common::layouts.master')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin/vendors/css/forms/select/select2.min.css">
    <style>
        .product-card {
            transition: all 0.3s ease;
            border: 2px solid #e9ecef;
            cursor: pointer;
            max-height: 420px;
        }

        .product-card.selected {
            border-color: #007bff;
            background-color: #f8f9fa;
        }

        .product-card:hover {
            border-color: #6c757d;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            height: 100px;
            object-fit: cover;
        }

        .price-input {
            width: 100%;
        }

        .card-title {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .form-group {
            margin-bottom: 0.75rem;
        }

        .form-check {
            margin-bottom: 0.5rem;
        }

        .card-body {
            padding: 1rem;
        }
    </style>
@endsection

@section('content')
    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">اضافة منتجات للفرع {{ $branch->getTranslations('title')['ar'] }}</h4>
            </div>
            <div class="card-body">
                <form class="form" action="{{ url('admin/branchs/' . $branch->id . '/products/store') }}" method="POST">
                    {{ csrf_field() }}

                    @if ($products && $products->count() > 0)
                        <div class="row">
                            @foreach ($products as $product)
                                <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-3">
                                    <div class="card product-card h-100"
                                        onclick="toggleProductSelection({{ $product->id }})">
                                        <div class="card-body text-center">
                                            @if ($product->images[0] && $product->images[0]->image)
                                                <img src="{{ $product->images[0]->image }}"
                                                    alt="{{ $product->getTranslations('title')['ar'] ?? $product->getTranslations('title')['en'] }}"
                                                    class="img-fluid product-image mb-2 rounded">
                                            @else
                                                <div
                                                    class="bg-light d-flex align-items-center justify-content-center product-image mb-2 rounded">
                                                    <i class="fas fa-image fa-2x text-muted"></i>
                                                </div>
                                            @endif

                                            <h6 class="card-title">
                                                {{ $product->getTranslations('title')['ar'] ?? $product->getTranslations('title')['en'] }}
                                            </h6>

                                            <p class="text-muted mb-2 small">
                                                السعر الأساسي: {{ number_format($product->price, 2) }} ريال
                                            </p>

                                            <input hidden type="number" class="form-control id-input form-control-sm"
                                                id="product_id_{{ $product->id }}"
                                                name="products[{{ $product->id }}][product_id]" min=1
                                                value="{{ $product->id }}" onclick="event.stopPropagation()">

                                            <div class="form-group mb-2">
                                                <label for="price_{{ $product->id }}" class="form-label small">سعر
                                                    الفرع</label>
                                                <input type="number" class="form-control price-input form-control-sm"
                                                    id="price_{{ $product->id }}"
                                                    name="products[{{ $product->id }}][price]" step="0.01"
                                                    min="0" value="{{ $product->price }}"
                                                    onclick="event.stopPropagation()">
                                            </div>

                                            <div class="form-check mb-2">
                                                <input type="hidden" name="products[{{ $product->id }}][selected]"
                                                    value="0">
                                                <input type="checkbox" class="form-check-input product-checkbox"
                                                    id="product_{{ $product->id }}"
                                                    name="products[{{ $product->id }}][selected]" value="1"
                                                    onchange="toggleProductCard(this)" onclick="event.stopPropagation()">
                                                <label class="form-check-label" for="product_{{ $product->id }}">
                                                    اختيار هذا المنتج
                                                </label>
                                            </div>

                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input"
                                                    id="active_{{ $product->id }}"
                                                    name="products[{{ $product->id }}][is_active]" value="1" checked
                                                    onclick="event.stopPropagation()">
                                                <label class="form-check-label" for="active_{{ $product->id }}">
                                                    تفعيل في الفرع
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary me-2">اضافة المنتجات المختارة</button>
                                <a href="{{ url('admin/branchs/' . $branch->id . '/products') }}"
                                    class="btn btn-secondary">الغاء</a>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <h4>لا توجد منتجات متاحة</h4>
                            <p>جميع المنتجات مضافة بالفعل لهذا الفرع أو لا توجد منتجات في النظام.</p>
                            <a href="{{ url('admin/branchs/' . $branch->id . '/products') }}"
                                class="btn btn-secondary">العودة</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function toggleProductCard(checkbox) {
            const card = checkbox.closest('.product-card');
            const priceInput = card.querySelector('.price-input');

            if (checkbox.checked) {
                card.classList.add('selected');
                priceInput.required = true;
            } else {
                card.classList.remove('selected');
                priceInput.required = false;
            }
        }

        function toggleProductSelection(productId) {
            const checkbox = document.getElementById('product_' + productId);
            checkbox.checked = !checkbox.checked;
            toggleProductCard(checkbox);
        }

        // Initialize form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');

            form.addEventListener('submit', function(e) {
                const selectedProducts = document.querySelectorAll('.product-checkbox:checked');

                if (selectedProducts.length === 0) {
                    e.preventDefault();
                    alert('يرجى اختيار منتج واحد على الأقل');
                    return false;
                }

                // Validate prices for selected products
                let hasError = false;
                selectedProducts.forEach(function(checkbox) {
                    const card = checkbox.closest('.product-card');
                    const priceInput = card.querySelector('.price-input');

                    if (!priceInput.value || parseFloat(priceInput.value) < 0) {
                        hasError = true;
                        priceInput.classList.add('is-invalid');
                    } else {
                        priceInput.classList.remove('is-invalid');
                    }
                });

                if (hasError) {
                    e.preventDefault();
                    alert('يرجى ادخال أسعار صحيحة لجميع المنتجات المختارة');
                    return false;
                }
            });
        });
    </script>
@endsection
