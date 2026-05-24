@extends('Layouts::app')
@section('title', __('cruds.service_category.title'))

@section('custom_css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.0/css/responsive.dataTables.min.css">

<link href="{{ asset('admin-assets/vendor/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin-assets/vendor/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />

<style>
    .switch-wrapper {
        position: relative;
        display: inline-block;
        width: 70px;
        height: 30px;
    }

    .switch-control {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .switch-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #d80909;
        border-radius: 30px;
        transition: 0.3s;
    }

    /* Toggle knob */
    .switch-slider::before {
        content: "";
        position: absolute;
        height: 24px;
        width: 24px;
        left: 3px;
        bottom: 3px;
        background-color: #fff;
        border-radius: 50%;
        transition: 0.3s;
    }

    /* ON / OFF text */
    .switch-slider::after {
        content: attr(data-off);
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        color: #fff;
        transition: 0.3s;
    }

    /* Checked state */
    .switch-control:checked + .switch-slider {
        background-color: #28a745;
    }

    .switch-control:checked + .switch-slider::before {
        transform: translateX(40px);
    }

    .switch-control:checked + .switch-slider::after {
        content: attr(data-on);
        left: 10px;
        right: auto;
    }
</style>
@endsection

@section('main-content')
    <div class="row">
        <div class="col-12 d-flex justify-content-between items-center">
            <div class="page-title-box">
                <h4 class="page-title">@lang('cruds.service_category.title')</h4>
            </div>
            <div class="my-3">
                <a href="javascript:void(0);"  class="btn btn-primary btnAddServiceCategory">@lang('global.create')</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        {{$dataTable->table(['class' => 'table mb-0', 'style' => 'width:100%;'])}}
                    </div>
                </div>
            </div> 
        </div> 
    </div>
@endsection

@section('custom_js')

@include('Service::service_category.partials.script')

@endsection