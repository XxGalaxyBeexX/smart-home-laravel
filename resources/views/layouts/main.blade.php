<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <meta name="theme-color" content="#f5f1ec" />

  <title>@yield('title', 'GLANCE • Smart Home Store')</title>




  @stack('head')
</head>
<script defer src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>

<body>


  @component('layouts.headerFooter')
      @yield('content')
  @endcomponent



  @stack('scripts')
</body>
</html>
