<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @vite(['resources/sass/app.scss', 'resources/js/app.js'])

  <!-- script -->
  {{-- <script src="{{ asset('static/js/app.js') }}" defer></script> --}}
  <!-- styles -->
  {{-- <link href="{{ asset('static/css/style.css') }}" rel="stylesheet"> --}}
  <link href="{{ asset('static/css/calendar.css') }}" rel="stylesheet">

  <title>@yield('title')</title>

  {{-- //metaタグを追加 --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- ajax --}}
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  
  <!-- moment lib -->
  <script src='https://cdn.jsdelivr.net/npm/moment@2.29.4/min/moment.min.js'></script>
  {{-- moment-timezone --}}
  <script src='https://cdn.jsdelivr.net/npm/moment-timezone@0.5.40/builds/moment-timezone-with-data.min.js'></script>
    
    
  {{-- fullcalendar --}}
  <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.17/index.global.min.js'></script>

  <!-- FullCalendarのGoogleカレンダー用ライブラリ -->
  <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/google-calendar@6.1.17/index.global.min.js"></script>

  {{-- fullcalendarの日付フォーマット --}}
  <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/moment@6.1.17/index.global.min.js'></script>

  <!-- the connector. must go AFTER moment-timezone -->
  <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/moment-timezone@6.1.17/index.global.min.js'></script>
  

</head>
<body>
  <header class="fixed-top">
    @include('layouts.header')
  </header>
  
  <div class="container body-container">
    @yield('content')
  </div>
  
  <footer class="footer bg-dark fixed-bottom">
    @include('layouts.footer')
  </footer>
</body>
</html>