<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Admin layout and partials blade files
        View::addNamespace('Layouts', base_path('app/Domains/Admin/Master/Layouts'));
        View::addNamespace('Auth', base_path('app/Domains/Admin/Auth/Views'));

        View::addNamespace('Dashboard', base_path('app/Domains/Admin/Dashboard/Views'));
        View::addNamespace('Setting', base_path('app/Domains/Admin/Setting/Views'));
        View::addNamespace('User', base_path('app/Domains/Admin/User/Views'));
        View::addNamespace('Service', base_path('app/Domains/Admin/Service/Views'));
        View::addNamespace('Advertisement', base_path('app/Domains/Admin/Advertisement/Views'));
        View::addNamespace('ReportReason', base_path('app/Domains/Admin/ReportReason/Views'));
        View::addNamespace('ReportUser', base_path('app/Domains/Admin/ReportReason/Views'));
        View::addNamespace('ReportReview', base_path('app/Domains/Admin/ReportReason/Views'));
        View::addNamespace('Skill', base_path('app/Domains/Admin/Skill/Views'));
        View::addNamespace('FavoritePlace', base_path('app/Domains/Admin/FavoritePlace/Views'));
        View::addNamespace('Faq', base_path('app/Domains/Admin/Faq/Views'));
        View::addNamespace('Plan', base_path('app/Domains/Admin/Plan/Views'));
        View::addNamespace('Subscription', base_path('app/Domains/Admin/Subscription/Views'));
        View::addNamespace('Transaction', base_path('app/Domains/Admin/Transaction/Views'));
        View::addNamespace('Role', base_path('app/Domains/Admin/Role/Views'));
        View::addNamespace('Staff', base_path('app/Domains/Admin/Staff/Views'));
        View::addNamespace('Scrapped', base_path('app/Domains/Admin/Scrapped/Views'));
        View::addNamespace('Ticket', base_path('app/Domains/Admin/Ticket/Views'));
        View::addNamespace('ContactUs', base_path('app/Domains/Admin/ContactUs/Views'));

        // Frontend Views
        // Admin layout and partials blade files
        View::addNamespace('FrontendLayouts', base_path('app/Domains/Frontend/Master/Layouts'));
        View::addNamespace('FrontendAuth', base_path('app/Domains/Frontend/Auth/Views'));
        View::addNamespace('FrontendDashboard', base_path('app/Domains/Frontend/Dashboard/Views'));
    }
}
