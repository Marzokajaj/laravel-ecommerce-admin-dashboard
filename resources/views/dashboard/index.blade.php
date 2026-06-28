@extends('dashboard.layout.layout')

@section('body')
    <!-- Page Header Start -->
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-lg-6">
                    <div class="page-header-left">
                        <h3>
                            لوحة التحكم
                            <small>إحصائيات المشروع</small>
                        </h3>
                    </div>
                </div>

                <div class="col-lg-6">
                    <ol class="breadcrumb pull-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin') }}">
                                <i data-feather="home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active">لوحة التحكم</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Statistics Start -->
    <div class="container-fluid">
        <div class="row">

            <div class="col-xl-3 col-md-6">
                <div class="card o-hidden widget-cards">
                    <div class="primary-box card-body">
                        <div class="media static-top-widget align-items-center">
                            <div class="icons-widgets">
                                <div class="align-self-center text-center">
                                    <i data-feather="folder"></i>
                                </div>
                            </div>

                            <div class="media-body">
                                <span class="m-0">الأقسام</span>
                                <h3 class="mb-0">
                                    {{ $categoriesCount }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card o-hidden widget-cards">
                    <div class="secondary-box card-body">
                        <div class="media static-top-widget align-items-center">
                            <div class="icons-widgets">
                                <div class="align-self-center text-center">
                                    <i data-feather="box"></i>
                                </div>
                            </div>

                            <div class="media-body">
                                <span class="m-0">المنتجات</span>
                                <h3 class="mb-0">
                                    {{ $productsCount }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card o-hidden widget-cards">
                    <div class="warning-box card-body">
                        <div class="media static-top-widget align-items-center">
                            <div class="icons-widgets">
                                <div class="align-self-center text-center">
                                    <i data-feather="image"></i>
                                </div>
                            </div>

                            <div class="media-body">
                                <span class="m-0">صور المنتجات</span>
                                <h3 class="mb-0">
                                    {{ $productImagesCount }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card o-hidden widget-cards">
                    <div class="danger-box card-body">
                        <div class="media static-top-widget align-items-center">
                            <div class="icons-widgets">
                                <div class="align-self-center text-center">
                                    <i data-feather="tag"></i>
                                </div>
                            </div>

                            <div class="media-body">
                                <span class="m-0">منتجات عليها تخفيض</span>
                                <h3 class="mb-0">
                                    {{ $discountedProductsCount }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Quick Links -->
        <div class="row mt-4">

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5>إدارة الأقسام</h5>
                        <p>عرض وإضافة وتعديل وحذف أقسام المنتجات.</p>

                        <a href="{{ route('dashboard.categories.index') }}" class="btn btn-primary">
                            فتح الأقسام
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5>إدارة المنتجات</h5>
                        <p>عرض وإضافة وتعديل المنتجات وصورها.</p>

                        <a href="{{ route('dashboard.products.index') }}" class="btn btn-primary">
                            فتح المنتجات
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h5>إعدادات الموقع</h5>
                        <p>تعديل الشعار وبيانات التواصل وروابط السوشيال.</p>

                        <a href="{{ route('dashboard.settings.index') }}" class="btn btn-primary">
                            فتح الإعدادات
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Statistics End -->
@endsection