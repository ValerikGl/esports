<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title')</title>
    @vite('resources/css/app.css','resources/js/app.js')
  </head>
  <body>
    @include ('partials.nav')
    @yield('content')
    <script type="module" src="/src/main.js"></script>
  </body>
</html>
