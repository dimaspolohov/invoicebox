<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Business lounge</title>
        <link rel="stylesheet" href="{{ url('/css/index.css') }}">
        <link rel="stylesheet" href="/css/owl.carousel.min.css">
        <link rel="stylesheet" href="/css/owl.theme.default.css">
    </head>
    <body>
        @yield('content')

        <script src="/js/jquery-3.7.1.min.js"></script>
        @vite(['resources/js/app.js'])
    </body>
</html>