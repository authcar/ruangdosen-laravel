<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

@include('partials.sidebar')

<div class="content">
    @yield('content')
</div>

</body>
</html>
