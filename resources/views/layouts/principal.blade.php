<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Mi aplicación')</title>
    <style>
      /* Small layout helpers so navbar doesn't cover content */
      body{font-family:Arial,Helvetica,sans-serif;margin:0;padding:0;background:#f7fafc;color:#2d3748}
      .site-nav{position:fixed;left:0;right:0;top:0;z-index:1000}
      .site-container{max-width:1100px;margin:100px auto 40px;padding:20px}
    </style>
  </head>
  <body>
    <div class="site-nav">
      @include('template.navbar')
    </div>

    <div class="site-container">
      @yield('content')
    </div>

    @includeIf('template.sidebar')

  </body>
</html>
