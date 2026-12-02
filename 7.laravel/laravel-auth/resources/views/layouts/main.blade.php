<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body>
    <header class="shadow py-3">
        <div class="flex justify-between items-center mx-auto max-w-300">
            <span class>UNICODE</span>
            <ul class="flex items-center gap-3">
                @if (auth()->check())
                <li>Chào: {{auth()->user()->name}}</li>
                <li><a href="#" onclick="document['logout-form'].submit(); return false;">Đăng xuất</a></li>
                <form action="/logout" method="post" name="logout-form">
                    @method("DELETE")
                    @csrf
                </form>
                @else
                <li><a href="/login">Login</a></li>
                <li><a href="/register">Register</a></li>
                @endif
            </ul>
        </div>
    </header>
    <main class="mx-auto py-5 max-w-300">
         @yield('content')
    </main>
</body>
</html>