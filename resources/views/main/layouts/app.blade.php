<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Palace</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-white">
    @include('main.components.navbar')


    @yield('content')

    @include('main.components.footer')


</body>
</html>