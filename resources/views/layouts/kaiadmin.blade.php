<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Panel')</title>

  <!-- KaiAdmin CSS (local assets in public/kaiadmin) -->
  <link rel="stylesheet" href="{{ asset('kaiadmin/assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('kaiadmin/assets/css/kaiadmin.min.css') }}">
  <link rel="stylesheet" href="{{ asset('kaiadmin/assets/css/plugins.css') }}">

    <style>
      /* small custom overrides to integrate with existing simple views */
      body { padding-top: 60px; }
      .content-area { max-width:1100px; margin: 0 auto; padding: 20px; }
    </style>
  </head>
  <body>
    <!-- Top navbar from template (simple include) -->
    <div class="wrapper d-flex">
      <aside style="width:260px;">
        @include('partials.sidebar')
      </aside>

      <div class="main-panel flex-grow-1">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-fluid">
            <a class="navbar-brand" href="#">KaiAdmin (integrado)</a>
          </div>
        </nav>

        <main class="content-area">
          @yield('content')
        </main>
      </div>
    </div>

  <!-- KaiAdmin / Bootstrap JS (local) -->
  <script src="{{ asset('kaiadmin/js/core/jquery-3.7.1.min.js') }}"></script>
  <script src="{{ asset('kaiadmin/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('kaiadmin/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('kaiadmin/js/kaiadmin.min.js') }}"></script>
    <script>
      // Small helper to show flash messages using bootstrap alerts
      (function(){
        const success = @json(session('success'));
        if(success){
          const div = document.createElement('div');
          div.className = 'alert alert-success';
          div.innerText = success;
          document.querySelector('.content-area').prepend(div);
        }
      })();
    </script>
  </body>
</html>
