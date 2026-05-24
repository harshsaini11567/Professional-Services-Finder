@extends('Layouts::app')
@section('title', __('global.dashboard'))

@section('custom_css')
@endsection

@section('main-content')

 
<div class="row mt-3">
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-primary">
            <div class="card-body">
                <a class="dashboard-card" href="{{route('customers.index')}}">
                    <div class="float-end">
                        <i class="ri-user-line widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" >@lang('cruds.customer.title')</h6>
                    <h2 class="my-2">{{ $customerCount }}</h2>
                </a>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-purple">
            <div class="card-body">
                <a class="dashboard-card" href="{{route('professionals.index')}}">
                    <div class="float-end">
                        <i class="ri-shield-user-line widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" >@lang('cruds.professional.title')</h6>
                    <h2 class="my-2">{{$professionalCount}}</h2>
                </a>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-purple">
            <div class="card-body">
                <a class="dashboard-card" href="{{route('subscriptions.index')}}">
                    <div class="float-end">
                        <i class="ri-vip-crown-line widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" >@lang('cruds.subscription.title')</h6>
                    <h2 class="my-2">{{$subscriptionCount}}</h2>
                </a>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card widget-flat text-bg-purple">
            <div class="card-body">
                <a class="dashboard-card" href="{{route('transactions.index')}}">
                    <div class="float-end">
                        <i class="ri-bank-card-line widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" >@lang('cruds.transaction.title')</h6>
                    <h2 class="my-2">{{$transactionCount}}</h2>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('custom_js')

@endsection