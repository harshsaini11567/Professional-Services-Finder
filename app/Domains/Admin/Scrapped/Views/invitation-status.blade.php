<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('cruds.scrapped.title') }}</title>

    <meta http-equiv="cache-control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="expires" content="0" />

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .status-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .status-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 430px;
            text-align: center;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
        .text-muted { color: #6c757d; }

        /* Spinner */
        .spinner {
            margin: 15px auto 0;
            width: 32px;
            height: 32px;
            border: 3px solid #cce7f5;
            border-top: 3px solid #0d6efd;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="status-wrapper">
    <div class="status-card">

        @if(session('success'))
            <i class="ri-checkbox-circle-fill text-success" style="font-size: 50px;"></i>
            <h3 class="text-success">{{ session('success') }}</h3>
        @endif

        @if(session('error'))
            <i class="ri-close-circle-fill text-danger" style="font-size: 50px;"></i>
            <h3 class="text-danger">{{ session('error') }}</h3>
        @endif

        <!-- <p class="text-muted" style="margin-top: 15px;">
            You will be redirected shortly. Please do not refresh this page.
        </p> -->

        <p class="text-muted" style="margin-top: 15px;">
            {{ session('lang') ? trans('messages.redirect_invitation_message', [], session('lang')) : __('messages.redirect_invitation_message') }}
        </p>
        <div class="spinner"></div>

    </div>
</div>

<script>
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.go(1);
    };

    setTimeout(function () {
        window.location.replace("{{ config('app.public_website_url') }}");
    }, 3000);
</script>

</body>
</html>
