@extends('common::layouts.master')

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin/vendors/css/tables/datatable/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin/vendors/css/tables/datatable/responsive.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin/vendors/css/tables/datatable/buttons.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin/vendors/css/tables/datatable/rowGroup.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin/vendors/css/pickers/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin/css-rtl/plugins/extensions/ext-component-sweet-alerts.css">
@endsection

@section('content')
    <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
            <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-start mb-0">اضافات المنتج</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item">اداره الفروع</li>
                            <li class="breadcrumb-item"><a href="{{ url('admin/branchs') }}">الفروع</a></li>
                            <li class="breadcrumb-item">{{ $branch->title }}</li>
                            <li class="breadcrumb-item"><a
                                    href="{{ url('admin/branchs/' . $branch->id . '/products') }}">المنتجات</a></li>
                            <li class="breadcrumb-item">ادارة اضافات {{ $product->title }}</li>
                            <li class="breadcrumb-item active">اضافات المنتج</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bordered table start -->
    <div class="row" id="table-bordered">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">اضافات منتج {{ $product->title }}</h4>
                    <div>
                        <a
                            href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/available-addons') }}">
                            <button type="button" class="btn btn-primary waves-effect waves-float waves-light">اضافة
                                جديد</button>
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>عدد القيم</th>
                                <th>اختيار متعدد</th>
                                <th>الاجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($addons as $addon)
                                <tr>
                                    <td>
                                        <span class="fw-bold">{{ $addon['addon']->title }}</span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge rounded-pill badge-light-info me-1">{{ count($addon['values']) }}
                                            قيم</span>
                                    </td>
                                    <td>
                                        @if ($addon['multi_select'] == 1)
                                            <span class="badge rounded-pill badge-light-warning me-1">اختيار متعدد</span>
                                        @else
                                            <span class="badge rounded-pill badge-light-info me-1">اختيار واحد</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/addons/' . $addon['id'] . '/edit') }}"
                                                class="btn btn-sm btn-outline-primary me-1">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>تعديل</span>
                                            </a>
                                            <form class="delete_form"
                                                action="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/addons/' . $addon['id']) }}"
                                                method="POST">
                                                {{ method_field('DELETE') }} {!! csrf_field() !!}
                                                <button class="btn btn-sm btn-outline-danger" type="submit"
                                                    onclick="return confirm('هل أنت متأكد من حذف هذه الاضافة وجميع قيمها؟');">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>حذف</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="alert alert-info mb-0">
                                            <h4 class="alert-heading">لا توجد اضافات</h4>
                                            <p class="mb-0">لم يتم إضافة أي اضافات لهذا المنتج في هذا الفرع بعد.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Bordered table end -->
@endsection

@section('js')
    @include('common::includes.datatable')

    @if (session('updated'))
        <script>
            Swal.fire({
                title: 'أحسنت!',
                text: 'لقد تم تعديل الاضافة بنجاح',
                icon: 'success',
                customClass: {
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
        </script>
    @endif

    @if (session('created'))
        <script>
            Swal.fire({
                title: 'أحسنت!',
                text: 'لقد تم انشاء الاضافة بنجاح',
                icon: 'success',
                customClass: {
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
        </script>
    @endif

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
