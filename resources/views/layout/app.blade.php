<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body class="box-border m-0 p-0">
    @include('includes.header')
    <div class="max-w-7xl mx-auto px-4">
        @yield('content')
    </div>
    @include('includes.footer')
</body>
</html>