@extends('dashboard.layout.layout')

@section('body')
    <div class="page-body">
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="page-header-left">
                            <h3> المنتجات
                            </h3>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <ol class="breadcrumb pull-right">
                            <li class="breadcrumb-item">
                                <a href="index.html">
                                    <i data-feather="home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">Digital</li>
                            <li class="breadcrumb-item active">Sub Category</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid Ends-->

        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <form class="form-inline search-form search-box">

                            </form>

                            <a class="btn btn-primary mt-md-0 mt-2" href="{{route('dashboard.products.create')}}">إضافة منتج جديد</a>
                           



                        </div>

                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="table-responsive table-desi">
                                <table class="table all-package table-category " id="editableTable">
                                    <thead>
                                        <tr>
                                            <th>الإسم</th>
                                            <th>القسم </th>
                                            <th>السعر الأساسي</th>
                                            <th>التخفيض الأساسي</th>    
                                            <th>الالوان</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr>
                                                <td>{{ $product->name }}</td>
                                                <td>{{ $product->category?->name ?? 'No Category' }}</td>
                                                <td>{{ $product->price }}</td>
                                                <td>{{ $product->discount_price ?? '-' }}</td>

                                                <td>
                                                    @if(is_array($product->colors))
                                                        {{ implode(', ', $product->colors) }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>

                                                <td class="actions-cell">
                                                    <div class="actions-wrapper">
                                                        <a href="{{ route('dashboard.products.edit', $product->id) }}"
                                                        class="btn btn-sm btn-primary action-btn">
                                                            Edit
                                                        </a>

                                                        <form action="{{ route('dashboard.products.destroy', $product->id) }}"
                                                            method="POST"
                                                            class="m-0">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="btn btn-sm btn-danger action-btn"
                                                                    onclick="return confirm('هل أنت متأكد من حذف المنتج؟')">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                    
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid Ends-->



    </div>
    </div>
    <style>
        #editableTable {
            table-layout: fixed;
        }

        #editableTable th,
        #editableTable td {
            vertical-align: middle;
            text-align: center;
            white-space: normal;
        }

        .actions-cell {
            width: 170px;
        }

        .actions-wrapper {
            display: flex;
            gap: 8px;
            justify-content: center;
            align-items: center;
            flex-wrap: nowrap;
        }

        #editableTable .action-btn {
            width: auto !important;
            min-width: 70px;
            padding: 6px 12px;
        }
    </style>
@endsection


