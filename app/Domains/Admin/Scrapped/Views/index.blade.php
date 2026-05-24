@extends('Layouts::app')
@section('title', __('cruds.scrapped.title'))

@section('custom_css')


<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.0/css/responsive.dataTables.min.css">

<link href="{{ asset('admin-assets/vendor/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin-assets/vendor/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}" rel="stylesheet" type="text/css" />

<style>
    .badge_area{
        border-radius: 10px;
        padding: 13px 10px 11px;
        background-color: #f7f7f7;
    }
    .badge-btn{
        font-weight: 500;
        font-size: 16px;
        line-height: 18px;
        color: #0197cd;
        display: inline-block;
        margin: 0 8px;
        padding: 2px 0 0;
    }
    .border-right{
        border-right: 1px solid #2D4379;
        padding-right: 18px;
    }
    .badge-btn:first-child{
        color: #c2a13c;
    }
    .dt-container.dt-empty-footer .dt-layout-row:first-of-type {
    justify-content: end;
}
</style>
@endsection

@section('main-content')

    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-between items-center">
            <div class="page-title-box">
                <h4 class="page-title">@lang('cruds.scrapped.title')</h4>
            </div>
            {{-- <div class="my-3 d-flex gap-2">
                <div class="badge_area">
                    <span class="badge-btn border-right">Pending: {{ $pendingCount }}</span>
                    <span class="badge-btn">Registered: {{ $registeredCount }}</span>
                </div>
                <!-- <button class="btn btn-primary" type="button" id="btnImportFolder">Import Json</button> -->
            </div> --}}
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="accordion scrapped-users-collapse" id="analyticsAccordion">
                <!-- Accordion Item -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="analyticsHeading">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#analyticsCollapse"
                                aria-expanded="false"
                                aria-controls="analyticsCollapse">
                                Analytics Summary
                        </button>
                    </h2>

                    <div id="analyticsCollapse"
                        class="accordion-collapse collapse"
                        aria-labelledby="analyticsHeading"
                        data-bs-parent="#analyticsAccordion">

                        <div class="accordion-body">

                            <div class="row">

                                <!-- Mail Sent -->
                                <div class="col-xxl-3 col-sm-6">
                                    <div class="card widget-flat text-bg-primary">
                                        <div class="card-body">
                                            <div class="float-end">
                                                <i class="ri-mail-send-line widget-icon"></i>
                                            </div>
                                            <h6 class="text-uppercase mt-0">
                                                @lang('cruds.scrapped.fields.is_mail_sent')
                                            </h6>
                                            <h2 class="my-2">{{ $stats->mail_sent ?? 0 }}</h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mail Opened -->
                                <div class="col-xxl-3 col-sm-6">
                                    <div class="card widget-flat text-bg-primary">
                                        <div class="card-body">
                                            <div class="float-end">
                                                <i class="ri-mail-open-line widget-icon"></i>
                                            </div>
                                            <h6 class="text-uppercase mt-0">
                                                @lang('cruds.scrapped.fields.is_mail_opened')
                                            </h6>
                                            <h2 class="my-2">{{ $stats->mail_opened ?? 0 }}</h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mail skipped -->
                                <div class="col-xxl-3 col-sm-6">
                                    <div class="card widget-flat text-bg-primary">
                                        <div class="card-body">
                                            <div class="float-end">
                                                <i class="ri-mail-unread-line widget-icon"></i>
                                            </div>
                                            <h6 class="text-uppercase mt-0">
                                                @lang('cruds.scrapped.fields.is_mail_skipped')
                                            </h6>
                                            <h2 class="my-2">{{ max(0, $stats->mail_sent - $stats->mail_opened) }}</h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- iOS Click -->
                                <div class="col-xxl-3 col-sm-6">
                                    <div class="card widget-flat text-bg-primary">
                                        <div class="card-body">
                                            <div class="float-end">
                                                <i class="ri-apple-line widget-icon"></i>
                                            </div>
                                            <h6 class="mt-0">
                                                CLICKED ON THE iOS LINK
                                                {{-- @lang('cruds.scrapped.fields.is_clicked_on_ios_link') --}}
                                            </h6>
                                            <h2 class="my-2">{{ $stats->ios_clicked ?? 0 }}</h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- Android Click -->
                                <div class="col-xxl-3 col-sm-6">
                                    <div class="card widget-flat text-bg-primary">
                                        <div class="card-body">
                                            <div class="float-end">
                                                <i class="ri-android-line widget-icon"></i>
                                            </div>
                                            <h6 class="text-uppercase mt-0">
                                                @lang('cruds.scrapped.fields.is_clicked_on_android_link')
                                            </h6>
                                            <h2 class="my-2">{{ $stats->android_clicked ?? 0 }}</h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- Onboarded -->
                                <div class="col-xxl-3 col-sm-6">
                                    <div class="card widget-flat text-bg-primary">
                                        <div class="card-body">
                                            <div class="float-end">
                                                <i class="ri-user-add-line widget-icon"></i>
                                            </div>
                                            <h6 class="text-uppercase mt-0">
                                                @lang('cruds.scrapped.fields.is_onboard_user')
                                            </h6>
                                            <h2 class="my-2">{{ $stats->onboarded ?? 0 }}</h2>
                                        </div>
                                    </div>
                                </div>

                                <!-- Active Users -->
                                <div class="col-xxl-3 col-sm-6">
                                    <div class="card widget-flat text-bg-primary">
                                        <div class="card-body">
                                            <div class="float-end">
                                                <i class="ri-group-line widget-icon"></i>
                                            </div>
                                            <h6 class="text-uppercase mt-0">
                                                @lang('cruds.scrapped.fields.active_user')
                                            </h6>
                                            <h2 class="my-2">{{ $stats->active_users ?? 0 }}</h2>
                                        </div>
                                    </div>
                                </div>

                            </div><!-- row -->

                        </div><!-- accordion-body -->
                    </div>
                </div>

            </div><!-- accordion -->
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
<script>
$(document).ready(function(e){
    function applyPagingTooltip(api) {
        var $container = $(api.table().container());

        $container.find('.dt-paging-button').each(function () {
            var idx = this.getAttribute('data-dt-idx');

            // only numeric pages (ignore prev/next)
            if (idx !== null && !isNaN(idx)) {
                this.setAttribute('data-page', Number(idx) + 1);
            }
        });
    }
});
</script>
@include('Scrapped::partials.script')

@endsection