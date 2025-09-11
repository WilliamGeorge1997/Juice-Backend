@extends('common::layouts.master')

@section('content')
    <div class="content-header row">
        <div class="content-header-left col-12 mb-2">
            <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-start mb-0">تعديل سعر خاصية
                        {{ $branchAttribute->productAttributeValue->attribute_value }}</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('admin/branchs') }}">الفروع</a></li>
                            <li class="breadcrumb-item">{{ $branch->title }}</li>
                            <li class="breadcrumb-item"><a
                                    href="{{ url('admin/branchs/' . $branch->id . '/products') }}">المنتجات</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/attributes') }}">خصائص
                                    {{ $product->title }}</a></li>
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
                    <h4 class="card-title">تعديل سعر الخاصية</h4>
                </div>
                <div class="card-body">
                    <form
                        action="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/attributes/' . $branchAttribute->product_attribute_value_id) }}"
                        method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label">اسم الخاصية</label>
                                    <input type="text" class="form-control"
                                        value="{{ $branchAttribute->productAttributeValue->attribute->title }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label">قيمة الخاصية</label>
                                    <input type="text" class="form-control"
                                        value="{{ $branchAttribute->productAttributeValue->attribute_value }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label">السعر الأساسي</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control"
                                            value="{{ $branchAttribute->productAttributeValue->price }}" readonly>
                                        <span class="input-group-text">ريال</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <label class="form-label">سعر الفرع <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="price"
                                            class="form-control @error('price') is-invalid @enderror"
                                            value="{{ old('price', $branchAttribute->price) }}" required>
                                        <span class="input-group-text">ريال</span>
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary me-1">حفظ التعديلات</button>
                                <a href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/attributes') }}"
                                    class="btn btn-outline-secondary">إلغاء</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
