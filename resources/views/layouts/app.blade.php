<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>
    <style>
    body {
        font-family: 'Lexend Deca', ui-sans-serif, system-ui;
    }
</style>

<div class="app-layout">
    @include('partials.sidebar')

    <div class="content p-6">
        @yield('content')
    </div>
</div>

</body>
</html>
