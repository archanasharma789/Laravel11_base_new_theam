<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="base-url" content="{{ url('/') }}" />
    <title>Base | Dashboard</title>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Advanced user management with data tables, CRUD operations, and bulk actions">
    <meta name="keywords" content="bootstrap, admin, dashboard, users, data tables, CRUD">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{asset('/icons/favicon.svg')}}">
    <link rel="icon" type="image/png" href="{{asset('/icons/favicon.png')}}">
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- PWA Manifest -->
    <link rel="manifest" href="{{asset('js/manifest-DTaoG9pG.json')}}">
    
    <!-- Preload critical fonts -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- ckeditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/38.1.0/classic/ckeditor.js"></script>

    <!-- Styles now in SCSS files -->
    <script type="module" crossorigin src="{{asset('js/vendor-bootstrap-C9iorZI5.js')}}"></script>
    <script type="module" crossorigin src="{{asset('js/vendor-charts-DGwYAWel.js')}}"></script>
    <script type="module" crossorigin src="{{asset('js/vendor-ui-CflGdlft.js')}}"></script>
    <script type="module" crossorigin src="{{asset('js/main-B24LRf0x.js')}}"></script>
    <script type="module" crossorigin src="{{asset('js/users-DaDyOi2I.js')}}"></script>
    <link rel="stylesheet" crossorigin href="{{asset('js/main-BQhM7myw.css')}}">

     <!-- sweetalert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
