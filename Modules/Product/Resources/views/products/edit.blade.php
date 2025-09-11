@extends('common::layouts.master')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin/vendors/css/forms/select/select2.min.css">
@endsection
@section('content')
    <div class="col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">تعديل البيانات الخاصه بالمنتج {{ $product['title'] }}</h4>
            </div>
            <div class="card-body">
                <form class="form form-horizontal" action="{{ url('admin/products/' . $product->id) }}" method="POST"
                    enctype="multipart/form-data">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}
                    <p class="alert alert-danger" style="text-align: center"> {{ session('alert_msg') }}</p>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3 text-center">
                                    <label class="col-form-label" for="fname-icon"> الاسم باللغة العربية</label>
                                </div>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i data-feather="user"></i></span>
                                        <input type="text" id="fname-icon" value="{{ $product['title'] }}"
                                            class="form-control" name="title_ar" placeholder="الاسم باللغة العربية" />
                                        @error('title_ar')
                                            <p class="alert alert-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3 text-center">
                                    <label class="col-form-label" for="fname-icon"> الاسم باللغة الانجليزية</label>
                                </div>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i data-feather="user"></i></span>
                                        <input type="text" id="fname-icon"
                                            value="{{ $product->getTranslations('title')['en'] }}" class="form-control"
                                            name="title_en" placeholder="الاسم باللغة الانجليزية" />
                                        @error('title_en')
                                            <p class="alert alert-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3 text-center">
                                    <label class="col-form-label" for="fname-icon"> الوصف باللغة العربية</label>
                                </div>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i data-feather="user"></i></span>
                                        <input type="text" id="fname-icon" value="{{ @$product['description'] }}"
                                            class="form-control" name="description_ar" placeholder="الوصف باللغة العربية" />
                                        @error('description_ar')
                                            <p class="alert alert-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3 text-center">
                                    <label class="col-form-label" for="fname-icon"> الوصف باللغة الانجليزية</label>
                                </div>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i data-feather="user"></i></span>
                                        <input type="text" id="fname-icon"
                                            value="{{ @$product->getTranslations('description')['en'] }}"
                                            class="form-control" name="description_en"
                                            placeholder="الوصف باللغة الانجليزية" />
                                        @error('description_en')
                                            <p class="alert alert-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3 text-center">
                                    <label class="col-form-label" for="pass-icon">الفئة</label>
                                </div>
                                <div class="col-sm-9">
                                    <div class="input-group-merge">
                                        <select class="form-select" name="category_id">
                                            @foreach ($viewModel->categories() as $category)
                                                <option value="{{ $category->id }}"
                                                    @if ($product['category_id'] == $category->id) selected @endif>
                                                    {{ $category->getTranslations('title')['en'] }} -
                                                    {{ $category->getTranslations('title')['ar'] }} </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <p class="alert alert-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3 text-center">
                                    <label class="col-form-label" for="fname-icon">السعر</label>
                                </div>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i data-feather="user"></i></span>
                                        <input type="number" step=".01" value="{{ $product['price'] }}"
                                            id="fname-icon" class="form-control" name="price" placeholder="السعر" />
                                        @error('price')
                                            <p class="alert alert-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="col-12 mb-2">
                            <div class="mb-1 row">
                                <div class="col-sm-3 text-center">
                                    <label class="col-form-label" for="pass-icon">الصور</label>
                                </div>
                                <div class="col-sm-9">
                                    <div class="input-group input-group-merge">
                                        <span class="input-group-text"><i data-feather="images"></i></span>
                                        <input type="file" @if (count($product->images) == 0) required @endif
                                            id="pass-icon" class="form-control sliderImages" name="images[]"
                                            placeholder="الصور" multiple />
                                        @error('images')
                                            <p class="alert alert-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="images-container d-flex flex-row flex-wrap"
                                style="display: flex !important;margin-right:25%">
                                @for ($j = 0; $j < count($product->images); $j++)
                                    <div class="image-container position-relative"
                                        image-id="{{ $product->images[$j]->image }}"
                                        style="width: 120px; height: 120px;margin: 2px 7px;margin-top:10px"
                                        image-index="{{ $product->images[$j]->id }}" image-name="">
                                        <a href="{{ asset($product->images[$j]->image) }}" data-bs-toggle="modal"
                                            data-bs-target="#imageModal{{ $product->images[$j]->id }}">
                                            <img style="width: 100%; height: 100%" class="border p-1"
                                                src="{{ asset($product->images[$j]->image) }}">
                                        </a>
                                        <span class="position-absolute text-center"
                                            style="color: white; width: 20px; height: 20px; background: red; top: 0; border-radius: 10px; padding-top: 1px; right: -10px;cursor: pointer"
                                            onclick="removeImage(this,{{ $product->images[$j]->id }},'هل ترغب فى تاكيد عملية الحذف')">X</span>

                                        <!-- Modal -->
                                        <div class="modal fade" id="imageModal{{ $product->images[$j]->id }}"
                                            tabindex="-1"
                                            aria-labelledby="imageModalLabel{{ $product->images[$j]->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="imageModalLabel{{ $product->images[$j]->id }}">صورة المنتج
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <img src="{{ asset($product->images[$j]->image) }}"
                                                            alt="image" class="img-fluid">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>


                        <div class="col-12">
                            <div class="mb-1 row">
                                <div class="col-sm-3 text-center">
                                    <label class="col-form-label" for="pass-icon">الاضافات</label>
                                </div>
                                <div class="col-sm-9">
                                    <div class="input-group-merge">
                                        <select name="addons[]" class="select2 form-select select2-hidden-accessible"
                                            id="select2-multiple" multiple="" data-select2-id="select2-multiple"
                                            tabindex="-1" aria-hidden="true">
                                            @foreach ($viewModel->addons() as $addon)
                                                <option @if (in_array($addon['id'], $addon_ids->toArray())) selected @endif
                                                    value="{{ $addon->id }}">{{ $addon->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-9 offset-sm-3">
                            <div class="mb-1">
                                <div class="form-check">
                                    <input type="checkbox" value="1" @if ($product->is_active == 1) checked @endif
                                        name="is_active" class="form-check-input" id="customCheck2" />
                                    <label class="form-check-label" for="customCheck2">تفعيل</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary me-1">تعديل</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        function removeImage(button, val, confirmText) {
            if (confirm(confirmText) == true) {
                $(button).parent().remove()
                $.ajax({
                    url: '{{ url('admin/deleteProductPhoto') }}',
                    type: "POST",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        product_photo_id: val,
                    },
                    success: function(result) {
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            }
        }
    </script>
    <script src="{{ asset('') }}admin/vendors/js/forms/select/select2.full.min.js"></script>

    <script>
        var select = $('.select2');
        select.each(function() {
            var $this = $(this);
            $this.wrap('<div class="position-relative"></div>');
            $this.select2({
                dropdownAutoWidth: true,
                width: '100%',
                dropdownParent: $this.parent()
            });
        });
    </script>
@endsection
