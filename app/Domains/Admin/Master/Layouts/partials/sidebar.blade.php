<div class="leftside-menu">

    <!-- Brand Logo Light -->
    <a href="{{ route('dashboard') }}" class="logo logo-light">
        <span class="logo-lg">
            <img src="{{ getSetting('site_logo') ? getSetting('site_logo') : asset(config('constant.default.logo')) }}" alt="logo">
        </span>
        <span class="logo-sm">
            <img src="{{ getSetting('site_logo') ? getSetting('site_logo') : asset(config('constant.default.logo')) }}" alt="small logo">
        </span>
    </a>

    <!-- Brand Logo Dark -->
    <a href="javascript::void(0);" class="logo logo-dark">
        <span class="logo-lg">
            <img src="{{ getSetting('site_logo') ? getSetting('site_logo') : asset(config('constant.default.logo')) }}" alt="dark logo">
        </span>
        <span class="logo-sm">
            <img src="{{ getSetting('site_logo') ? getSetting('site_logo') : asset(config('constant.default.logo')) }}" alt="small logo">
        </span>
    </a>

    <!-- Sidebar -left -->
    <div class="h-100" id="leftside-menu-container" data-simplebar>
        <!--- Sidemenu -->
        <ul class="side-nav">

            {{-- Dashboard Menu --}}
            <li class="side-nav-item {{ request()->is('dashboard') ? 'menuitem-active' : ''}}">
                <a href="{{ route('dashboard') }}" class="side-nav-link {{ request()->is('dashboard') ? 'active' : ''}}">
                    <i class="ri-dashboard-3-line"></i>
                    <span> @lang('cruds.menus.dashboard') </span>
                </a>
            </li>

            {{-- Customer Menu --}}
            @can('customer_access')
            <li class="side-nav-item {{ request()->is('customers*') ? 'menuitem-active' : ''}}">
                <a href="{{ route('customers.index') }}" class="side-nav-link {{ request()->is('customers*') ? 'active' : ''}}">
                    <i class="ri-user-line"></i>
                    <span> @lang('cruds.menus.customer') </span>
                </a>
            </li>
            @endcan

            {{-- Professional Menu --}}
            @can('professional_access')
            <li class="side-nav-item {{ request()->is('professionals*') ? 'menuitem-active' : ''}}">
                <a href="{{ route('professionals.index') }}" class="side-nav-link {{ request()->is('professionals*') ? 'active' : ''}}">
                    <i class="ri-shield-user-line"></i>
                    <span> @lang('cruds.menus.professional') </span>
                </a>
            </li>
            @endcan

            {{-- Advertisement Menu --}}
            @can('advertisement_access')
            <li class="side-nav-item {{ request()->is('advertisements*') ? 'menuitem-active' : ''}}">
                <a href="{{ route('advertisements.index') }}" class="side-nav-link {{ request()->is('advertisements*') ? 'active' : ''}}">
                    <i class=" ri-megaphone-line"></i>
                    <span> @lang('cruds.menus.advertisement') </span>
                </a>
            </li>
            @endcan

            {{-- Service Category Menu --}}
            @can('service_category_access')
            <li class="side-nav-item {{ request()->is('service-categories*') ? 'menuitem-active' : ''}}">
                <a href="{{ route('service-categories.index') }}" class="side-nav-link {{ request()->is('service-categories*') ? 'active' : ''}}">
                    <i class=" ri-tools-line"></i>
                    <span> @lang('cruds.menus.service_category') </span>
                </a>
            </li>
            @endcan

            {{-- Favorite Place Menu --}}
            {{-- @can('favorite_place_access')
            <li class="side-nav-item {{ request()->is('favorite-places*') ? 'menuitem-active' : ''}}">
                <a href="{{ route('favorite-place.index') }}" class="side-nav-link {{ request()->is('favorite-places*') ? 'active' : ''}}">
                    <i class=" ri-earth-line"></i>
                    <span> @lang('cruds.menus.favorite_place') </span>
                </a>
            </li>
            @endcan --}}

            {{-- Faq Menu --}}
            @can('faq_access')
            <li class="side-nav-item {{ request()->routeIs('faqs.*') ? 'menuitem-active' : '' }}">
                <a href="{{ route('faqs.index') }}" class="side-nav-link {{ request()->routeIs('faqs.*') ? 'active' : '' }}">
                    <i class="ri-questionnaire-line"></i>
                    <span>@lang('cruds.menus.faq')</span>
                </a>
            </li>
            @endcan

            

            {{-- Report Reason Menu --}}
            @can('report_reason_access')
            <!-- <li class="side-nav-item {{ request()->is('report-reasons*') ? 'menuitem-active' : ''}}">
                <a href="{{ route('report-reasons.index') }}" class="side-nav-link {{ request()->is('report-reasons*') ? 'active' : ''}}">
                    <i class=" ri-edit-2-line"></i>
                    <span> @lang('cruds.menus.report_reason') </span>
                </a>
            </li> -->
            @endcan

             {{-- Report User Menu --}}
            @can('report_user_access')
            <li class="side-nav-item {{ request()->is('report-users*') ? 'menuitem-active' : ''}}">
                <a href="{{ route('report-users.index') }}" class="side-nav-link {{ request()->is('report-users*') ? 'active' : ''}}">
                    <i class=" ri-user-unfollow-line"></i>
                    <span> @lang('cruds.menus.report_user') </span>
                </a>
            </li>
            @endcan

            {{-- Report Review Menu --}}
            @can('report_review_access')
            <li class="side-nav-item {{ request()->is('report-reviews*') ? 'menuitem-active' : ''}}">
                <a href="{{ route('report-reviews.index') }}" class="side-nav-link {{ request()->is('report-reviews*') ? 'active' : ''}}">
                    <i class=" ri-file-search-line"></i>
                    <span> @lang('cruds.menus.report_review') </span>
                </a>
            </li>
            @endcan

            {{-- Setting Menu --}}
            @can('plan_access')
            <li class="side-nav-item {{ request()->routeIs('plans.*') ? 'menuitem-active' : '' }}">
                <a href="{{ route('plans.index') }}" class="side-nav-link {{ request()->routeIs('plans.*') ? 'active' : '' }}">
                    <i class="ri-price-tag-3-line"></i>
                    <span>@lang('cruds.menus.plan')</span>
                </a>
            </li>
            @endcan

            {{-- Subscription Menu --}}
            @can('subscription_access')
            <li class="side-nav-item {{ request()->routeIs('subscriptions.*') ? 'menuitem-active' : '' }}">
                <a href="{{ route('subscriptions.index') }}" class="side-nav-link {{ request()->routeIs('subscription.*') ? 'active' : '' }}">
                    <i class="ri-vip-crown-line"></i>
                    <span>@lang('cruds.menus.subscription')</span>
                </a>
            </li>
            @endcan

            {{-- Transaction Menu --}}
            @can('transaction_access')
            <li class="side-nav-item {{ request()->routeIs('transactions.*') ? 'menuitem-active' : '' }}">
                <a href="{{ route('transactions.index') }}" class="side-nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <i class="ri-bank-card-line"></i>
                    <span>@lang('cruds.menus.transaction')</span>
                </a>
            </li>
            @endcan

            {{-- Role Menu --}}
            @can('role_access')
            <li class="side-nav-item {{ request()->is('roles') ? 'menuitem-active' : ''}}">
                <a href="{{ route('roles.index') }}" class="side-nav-link {{ request()->is('roles') ? 'active' : ''}}">
                    <i class="ri-user-star-line"></i>
                    <span> @lang('cruds.menus.role') </span>
                </a>
            </li>
            @endcan

            {{-- System User Menu --}}
            @can('staff_access')
            <li class="side-nav-item {{ request()->routeIs('system-users.*') ? 'menuitem-active' : '' }}">
                <a href="{{ route('system-users.index') }}" class="side-nav-link {{ request()->routeIs('system-users.*') ? 'active' : '' }}">
                    <i class="ri-user-settings-line"></i>
                    <span>@lang('cruds.menus.system_user')</span>
                </a>
            </li>
            @endcan
            
            {{-- Scrappred User Menu --}}
            @can('scrapped_access')
            <li class="side-nav-item {{ request()->routeIs('scrappeds.*') ? 'menuitem-active' : '' }}">
                <a href="{{ route('scrappeds.index') }}" class="side-nav-link {{ request()->routeIs('scrappeds.*') ? 'active' : '' }}">
                    <i class="ri-user-search-line"></i>
                    <span>@lang('cruds.menus.scrapped')</span>
                </a>
            </li>
            @endcan

            {{-- Ticket User Menu --}}
            @can('ticket_access')
            <li class="side-nav-item {{ request()->routeIs('ticket-users.*') || request()->routeIs('tickets.show') ? 'menuitem-active' : '' }}">
                <a href="{{ route('ticket-users.index') }}" class="side-nav-link {{ request()->routeIs('ticket-users.*') || request()->routeIs('tickets.show') ? 'active' : '' }}">
                    <i class="ri-message-line"></i>
                    <span>@lang('cruds.menus.ticket')</span>
                </a>
            </li>
            @endcan

             {{-- Contact Us Menu --}}
             @can('contact_us_access')
             <li class="side-nav-item {{ request()->routeIs('contact-us.*') ? 'menuitem-active' : '' }}">
                 <a href="{{ route('contact-us.index') }}" class="side-nav-link {{ request()->routeIs('contact-us.*') ? 'active' : '' }}">
                     <i class="ri-contacts-line"></i>
                     <span>@lang('cruds.menus.contact_us')</span>
                 </a>
             </li>
             @endcan

            {{-- Setting Menu --}}
            @can('setting_access')
            <li class="side-nav-item {{ request()->routeIs('settings.*') ? 'menuitem-active' : '' }}">
                <a href="{{ route('settings.index') }}" class="side-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="ri-settings-3-line"></i>
                    <span>@lang('cruds.menus.setting')</span>
                </a>
            </li>
            @endcan
        </ul>
        <!--- End Sidemenu -->

        <div class="clearfix"></div>
    </div>
</div>