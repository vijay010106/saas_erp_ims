<!DOCTYPE html>
<html lang="{{ $currentLocale ?? 'en' }}" dir="{{ ($isRtl ?? false) ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>@yield('title', 'Admin Dashboard') - SCHOOL ERP</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}">
    {{-- Dynamic font based on active locale --}}
    @php
        $fontMap = [
            'hi' => 'Noto+Sans+Devanagari:wght@400;600;700',
            'mr' => 'Noto+Sans+Devanagari:wght@400;600;700',
            'ta' => 'Noto+Sans+Tamil:wght@400;600;700',
            'bn' => 'Noto+Sans+Bengali:wght@400;600;700',
            'gu' => 'Noto+Sans+Gujarati:wght@400;600;700',
            'pa' => 'Noto+Sans+Gurmukhi:wght@400;600;700',
            'kn' => 'Noto+Sans+Kannada:wght@400;600;700',
            'te' => 'Noto+Sans+Telugu:wght@400;600;700',
            'ur' => 'Noto+Nastaliq+Urdu:wght@400;700',
        ];
        $gFont = $fontMap[$currentLocale ?? 'en'] ?? 'Roboto:ital,wght@0,400;0,500;0,700;0,900';
    @endphp
    <link href="https://fonts.googleapis.com/css2?family={{ $gFont }}&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/icons/flags/flags.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('styles')
    {{-- RTL Global Overrides --}}
    @if($isRtl ?? false)
    <style>
        body, .page-wrapper, .main-wrapper, .page-header, .card, .form-control, .input-group { direction: rtl; text-align: right; }
        .sidebar { right: 0; left: auto; }
        .page-wrapper { margin-right: 260px; margin-left: 0; }
        .breadcrumb-item + .breadcrumb-item { padding-left: 0; padding-right: 0.5rem; }
        .breadcrumb-item + .breadcrumb-item::before { float: right; padding-right: 0; padding-left: 0.5rem; content: "\\\\"; }
        .me-1, .me-2, .me-3 { margin-right: 0 !important; margin-left: 0.25rem !important; }
        .ms-1, .ms-2, .ms-3 { margin-left: 0 !important; margin-right: 0.25rem !important; }
        .text-start { text-align: right !important; }
        .ps-3, .ps-4 { padding-right: var(--bs-padding-x) !important; padding-left: 0 !important; }
        .pe-3, .pe-4 { padding-left: var(--bs-padding-x) !important; padding-right: 0 !important; }
        .dropdown-menu { text-align: right; }
        .alert { text-align: right; }
        table { direction: rtl; }
        th, td { text-align: right; }
        .modal-header .btn-close { margin-left: 0; margin-right: auto; }
        .input-group > :not(:first-child) { border-radius: 6px 0 0 6px !important; }
        .input-group > :first-child { border-radius: 0 6px 6px 0 !important; }
    </style>
    @endif
    {{-- Locale Font Override --}}
    @if(isset($localeFont) && !in_array($currentLocale ?? 'en', ['en']))
    <style>
        body, .form-control, .btn, h1,h2,h3,h4,h5,h6, p, span, label, td, th {
            font-family: '{{ $localeFont }}', sans-serif !important;
        }
    </style>
    @endif
</head>

<body>

    <div class="main-wrapper">
        @if(session()->has('impersonator_id'))
        <div class="bg-warning text-dark px-3 py-2 text-center" style="z-index: 1050; position: fixed; top: 0; width: 100%; border-bottom: 2px solid #e0a800;">
            <strong><i class="fas fa-user-secret me-2"></i> Impersonation Mode Active</strong> 
            You are currently viewing the system as a School Admin. 
            <form action="{{ route('impersonate.stop') }}" method="POST" class="d-inline ms-3">
                @csrf
                <button type="submit" class="btn btn-sm btn-dark">Return to Super Admin</button>
            </form>
        </div>
        <style>
            .header { top: 40px !important; }
            .sidebar { top: 100px !important; }
            .page-wrapper { padding-top: 100px !important; }
        </style>
        @endif

        @include('layouts.partials._header')

        @include('layouts.partials._sidebar')

        <div class="page-wrapper">
            <div class="content container-fluid">
                @yield('content')
            </div>
            @include('layouts.partials._footer')
        </div>
    </div>

    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/feather.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/slimscroll/jquery.slimscroll.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/apexchart/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/apexchart/chart-data.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    @stack('scripts')
</body>

</html>