<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Administració Web</title>

    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('backend/vendors/iconfonts/mdi/font/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/css/mim/style.css') }}">

    <link rel="shortcut icon" href="{{ asset('backend/images/favicon.ico') }}" />

    <meta name="robots" content="noindex,follow">

    <style>
        .content-wrapper {
            background: #fff !important;
        }
        /* Ajust per a que la imatge lateral es vegi bé si la plantilla la carrega per CSS */
        .login-half-bg {
            background: url("{{ asset('backend/images/login-bg.jpg') }}");
            background-size: cover;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-stretch auth auth-img-bg">
                <div class="row flex-grow">
                    <div class="col-lg-6 d-flex align-items-center justify-content-center">
                        <div class="auth-form-transparent text-left p-3">
                            <div class="brand-logo">
                                <img src="{{ asset('backend/images/logo_login.svg') }}" alt="Logo">
                            </div>
                            <h4>Benvingut/da</h4>
                            <h6 class="font-weight-light">Zona restringida</h6>
                            
                            @yield('content')
                        </div>
                    </div>
                    <div class="col-lg-6 login-half-bg d-flex flex-row">
                        <p class="text-white font-weight-medium text-center flex-grow align-self-end">
                            <a style="color: white" target="_blank" href="http://www.webmastervic.com/">Disseny web: Webmastervic</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('backend/vendors/js/vendor.bundle.base.js') }}"></script>
</body>
</html>