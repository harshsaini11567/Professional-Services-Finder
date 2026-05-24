<style>
    .logo-topbar{display: block;}
</style>

<div class="navbar-custom">
    <div class="topbar container-fluid">
        <div class="d-flex justify-content-center gap-1 py-2 w-100">
            <div class="logo-topbar">
                <a href="#" class="logo-light">
                    <span class="logo-lg">
                        <img src="{{ getSetting('site_logo') ? getSetting('site_logo') : asset(config('constant.default.logo')) }}" alt="logo">
                    </span>
                    <span class="logo-sm">
                        <img src="{{ getSetting('site_logo') ? getSetting('site_logo') : asset(config('constant.default.logo')) }}" alt="small logo">
                    </span>
                </a>
            </div>
            <!-- <button class="button-toggle-menu">
                <i class="ri-menu-line"></i>
            </button>
            <button class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <div class="lines">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button> -->
        </div>
    </div>
</div>