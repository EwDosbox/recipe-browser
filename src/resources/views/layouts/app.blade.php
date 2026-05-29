<!DOCTYPE html>
<html>
<head>
    <title>My Recipe Browser</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>...</nav>

    <main>
        @yield('content')
    </main>

    <footer>...</footer>
</body>
</html>