<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('./css/bootstrap.min.css') }}">
    <script src="{{ asset('./js/bootstrap.bundle.min.js') }}"></script>

    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100vh;
        }
    </style>
</head>
<body>
@auth
    <x-inactivity-modal/>
@endauth
@yield('content')
</body>
</html>
