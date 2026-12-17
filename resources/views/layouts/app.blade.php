<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

  <meta charset="UTF-8">

  <title>@yield('title', 'Book Library')</title>

  <link rel="stylesheet"

        href="{{ asset('css/style.css') }}">

</head>

<body>

  @include('partials.header')

  <main class="container">

    @yield('content')

  </main>

 

  @include('partials.footer')

</body>

</html>