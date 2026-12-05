<!DOCTYPE html>
<html lang="{{ $locale ?? 'en' }}" dir="{{ $site_direction ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Marketer Portal') · Aduanefie</title>
    @php($store_logo = \App\Models\BusinessSetting::where(['key' => 'icon'])->first() ?? \App\Models\BusinessSetting::where(['key' => 'logo'])->first())
    @php($store_logo_url = \App\CentralLogics\Helpers::get_full_url('business', $store_logo?->value ?? '', $store_logo?->storage[0]?->value ?? 'public', 'favicon'))
    <link rel="shortcut icon" href="{{ $store_logo_url }}">
    <link rel="icon" type="image/png" href="{{ $store_logo_url }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/vendor.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/vendor/icon-set/style.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/theme.minc619.css?v=1.0') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/style.css') }}">
    <style>
        :root {
            --ink: var(--primary-clr, #67513A);
            --muted: #677788;
            --line: #E7EAF3;
            --bg: #F8FAFD;
            --brand: var(--primary-clr, #67513A);
            --danger: #b3261e;
            --warn: #8a5a00;
        }
        body {
            margin: 0;
            background: var(--bg);
            color: #1E2022;
        }
        .wrap { max-width: 1180px; margin: 0 auto; padding: 0 16px 48px; }
        .card { background: #fff; border: 1px solid var(--line); border-radius: 10px; padding: 18px; margin-bottom: 16px; box-shadow: 0 3px 6px rgba(140, 152, 164, 0.05); }
        h1 { font-size: 20px; font-weight: 700; margin: 0 0 4px; }
        h2 { font-size: 16px; font-weight: 700; margin: 0 0 12px; }
        .muted { color: var(--muted); }
        .small { font-size: 13px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        th { font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); background: #F8FAFD; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 12px; }
        .stat { background: #fff; border: 1px solid var(--line); border-radius: 10px; padding: 14px; }
        .stat .label { font-size: 12px; text-transform: uppercase; letter-spacing: .03em; color: var(--muted); font-weight: 600; }
        .stat .value { font-size: 20px; font-weight: 700; margin-top: 4px; color: #1E2022; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 12px; border: 1px solid var(--line); background: #f8fafc; font-weight: 600; }
        .badge.pending { color: var(--warn); border-color: #f0d9a8; background: #fdf6e6; }
        .badge.eligible { color: var(--brand); border-color: #b9e0d1; background: #eaf6f1; }
        .badge.in_payout { color: var(--primary-clr, #67513A); border-color: #c7d7fb; background: #eef3ff; }
        .badge.paid { color: #166534; border-color: #c7e6cf; background: #eefaf1; }
        .badge.void, .badge.rejected { color: var(--danger); border-color: #f2c9c6; background: #fdf1f0; }
        .badge.requested, .badge.approved { color: var(--warn); border-color: #f0d9a8; background: #fdf6e6; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input[type=text], input[type=tel], input[type=password], input[type=email], select, textarea {
            width: 100%; padding: 8px 12px; border: 1px solid var(--line); border-radius: 6px;
            font-size: 14px; background: #fff; color: #1E2022; font-family: inherit;
        }
        input:focus, select:focus, textarea:focus { outline: 2px solid rgba(103, 81, 58, .2); border-color: var(--brand); }
        .field { margin-bottom: 14px; }
        button, .btn {
            display: inline-flex; align-items: center; justify-content: center;
            height: 38px; padding: 0 16px; border-radius: 6px; border: 1px solid var(--brand);
            background: var(--brand); color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none;
        }
        .btn.secondary, .btn--secondary { background: #fff; color: #1E2022; border-color: var(--line); }
        .btn-sm { height: 32px; padding: 0 12px; font-size: 12px; }
        .alert { border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; font-size: 13px; }
        .alert.error { background: #fdf1f0; border: 1px solid #f2c9c6; color: #7f1d1d; }
        .alert.ok { background: #eefaf1; border: 1px solid #c7e6cf; color: #14532d; }
        .captcha-row { display: flex; gap: 10px; align-items: center; }
        .captcha-row .captcha-img { border: 1px solid var(--line); border-radius: 8px; overflow: hidden; line-height: 0; background: #fff; }
        .captcha-row img { height: 44px; width: auto; display: block; }
        .empty { color: var(--muted); font-size: 13px; padding: 8px 0; margin: 0; }
        .pager { display: flex; gap: 10px; margin-top: 14px; font-size: 13px; }
        .page-header-title { text-transform:none; }
        .adf-list-row { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; padding:12px 0; border-bottom:1px solid var(--line); margin-bottom:12px; }
        summary { cursor:pointer; font-weight:600; min-height:44px; padding:10px 0; }
        input[type=date], input[type=number] { width:100%; padding:10px 12px; min-height:44px; border:1px solid var(--line); border-radius:6px; }
        dd { margin-bottom:12px; overflow-wrap:anywhere; }
        .grid > * { min-width:0; }
        @media (max-width: 720px) {
            input,select,textarea { font-size:16px !important; }
            h1 { font-size:24px; }
        }
    </style>
    @include('shared.design-system')
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/aduanefie-dashboard-shell.css?v=3') }}">
</head>
<body class="adf-partner-portal @hasSection('nav') adf-dashboard @endif">
@hasSection('nav')
    <a class="adf-skip-link" href="#workspace-content">Skip to content</a>
    <aside class="adf-dashboard-sidebar" aria-label="Marketer sidebar">
        @include('partials.dashboard._workspace-sidebar', ['navigation' => $__env->yieldContent('nav')])
    </aside>
    <dialog id="workspace-menu" class="adf-dashboard-drawer" aria-label="Workspace menu">
        <span class="adf-sheet-handle" aria-hidden="true"></span><h2 class="adf-sheet-title">Workspace menu</h2>
        <button type="button" class="secondary adf-drawer-close" data-workspace-close aria-label="Close navigation">Close <span aria-hidden="true">×</span></button>
        @include('partials.dashboard._workspace-sidebar', ['navigation' => $__env->yieldContent('nav')])
    </dialog>
    <div class="adf-dashboard-main">
        <header class="adf-dashboard-header">
            <button type="button" class="secondary adf-menu-toggle" data-workspace-menu aria-controls="workspace-menu" aria-expanded="false"><i class="tio-menu-hamburger" aria-hidden="true"></i> Menu</button>
            <button type="button" class="secondary adf-sidebar-toggle" data-sidebar-toggle aria-label="Collapse sidebar" aria-expanded="true"><i class="tio-menu-hamburger" aria-hidden="true"></i></button>
            <a class="adf-account-link" href="{{ route('marketer.account') }}" aria-label="Account settings"><span class="adf-avatar" aria-hidden="true">{{ mb_substr($marketer->f_name ?? 'M',0,1) }}</span><span>{{ $marketer->f_name ?? 'Account' }}</span></a>
        </header>
        <main id="workspace-content" class="adf-dashboard-content" tabindex="-1">
@else
    <main class="wrap adf-auth-content">
@endif
    @if ($errors->any())
        <div class="alert error" role="alert" tabindex="-1" data-form-errors>
            <strong>Please check the following:</strong>
            <ul style="margin:6px 0 0 18px;padding:0;">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif
    @if (session('status'))<div class="alert ok" role="status">{{ session('status') }}</div>@endif
    @yield('content')
    </main>
    @hasSection('nav')
        @include('shared.dynamic-submit-model')
    @endif
@hasSection('nav')
    </div>
    <script src="{{ asset('public/assets/admin/js/vendor.min.js') }}"></script>
    <script src="{{ asset('public/assets/admin/js/view-pages/common.js') }}"></script>
    <script src="{{ asset('public/assets/admin/js/aduanefie-dashboard-shell.js?v=7') }}" defer></script>
@endif
</body>
</html>
