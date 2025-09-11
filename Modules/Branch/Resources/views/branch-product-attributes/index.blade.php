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
                    <h2 class="content-header-title float-start mb-0">خصائص الفرع</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item">اداره الفروع</li>
                            <li class="breadcrumb-item"><a href="{{ url('admin/branchs') }}">الفروع</a></li>
                            <li class="breadcrumb-item">{{ $branch->title }}</li>
                            <li class="breadcrumb-item"><a
                                    href="{{ url('admin/branchs/' . $branch->id . '/products') }}">المنتجات</a></li>
                            <li class="breadcrumb-item">ادارة خصائص {{ $product->title }}</li>
                            <li class="breadcrumb-item active">الخصائص</li>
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
                    <h4 class="card-title">خصائص منتج {{ $product->title }}</h4>
                    <div>
                        <a
                            href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/available-attributes') }}">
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
                                <th>الزامي</th>
                                <th>اختيار متعدد</th>
                                <th>تعديل علي السعر الرئيسي</th>
                                <th>الاجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($branch_product_attributes as $branch_attribute)
                                <tr>
                                    <td>
                                        <span class="fw-bold">{{ $branch_attribute['title'] }}</span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge rounded-pill badge-light-info me-1">{{ count($branch_attribute['values']) }}
                                            قيم</span>
                                    </td>
                                    <td>
                                        @if ($branch_attribute['required'] == 1)
                                            <span class="badge rounded-pill badge-light-primary me-1">الزامي</span>
                                        @else
                                            <span class="badge rounded-pill badge-light-danger me-1">غير الزامي</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($branch_attribute['multi_select'] == 1)
                                            <span class="badge rounded-pill badge-light-warning me-1">اختيار متعدد</span>
                                        @else
                                            <span class="badge rounded-pill badge-light-info me-1">اختيار واحد</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($branch_attribute['override_price'] == 1)
                                            <span class="badge rounded-pill badge-light-primary me-1">تعديل علي السعر
                                                الرئيسي</span>
                                        @else
                                            <span class="badge rounded-pill badge-light-warning me-1">اضافة الي السعر
                                                الرئيسي</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/attributes/' . $branch_attribute['id'] . '/edit') }}"
                                                class="btn btn-sm btn-outline-primary me-1">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>تعديل</span>
                                            </a>
                                            <form class="delete_form"
                                                action="{{ url('admin/branchs/' . $branch->id . '/products/' . $product->id . '/attributes/' . $branch_attribute['id']) }}"
                                                method="POST">
                                                {{ method_field('DELETE') }} {!! csrf_field() !!}
                                                <button class="btn btn-sm btn-outline-danger" type="submit"
                                                    onclick="return confirm('هل أنت متأكد من حذف هذه الخاصية وجميع قيمها؟');">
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
                                            <h4 class="alert-heading">لا توجد خصائص</h4>
                                            <p class="mb-0">لم يتم إضافة أي خصائص لهذا المنتج في هذا الفرع بعد.</p>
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
                text: 'لقد تم تعديل الخاصية بنجاح',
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
                text: 'لقد تم انشاء الخاصية بنجاح',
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
