
<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="utf-8" />
    <title>{{ getSetting('site_title') ? getSetting('site_title') : config('app.name') }} | @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <meta content="" name="description" />
    <meta content="" name="author" /> --}}
    <meta content="{{ csrf_token() }}" name="csrf-token" />


    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ getSetting('favicon') ? getSetting('favicon') : asset(config('constant.default.favicon')) }}">

    @include('FrontendLayouts::partials.hstyle')

    <style>
        .content-page {
            position: relative;
            margin-left: 0;
            min-height: calc(100vh - var(--tz-topbar-height));
            padding: 0 .75rem var(--tz-footer-height);
            transition: all .25s ease-in-out;
        }
    </style>

    @yield('custom_css')
</head>
<body>
	<div class="loader-div" style="display: none;"><div><img src="{{asset(config('constant.default.page_loader'))}}" width="100"></div></div>

    <!-- Begin page -->
    <div class="wrapper">
    
        <!-- ========== Topbar Start ========== -->
        @include('FrontendLayouts::partials.header')
        <!-- ========== Topbar End ========== -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page pt-2">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">
                    @yield('main-content')
                </div>
                <!-- container -->
            </div>
             <!-- content -->

            @include('FrontendLayouts::partials.footer')
        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

	<div class="popup_render_div"></div>
	
    @include('FrontendLayouts::partials.fscript')

	@yield('custom_js')
</body>
</html>
