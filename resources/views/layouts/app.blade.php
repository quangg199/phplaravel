<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Project')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        @yield('content')
        
        <div style="margin-top: 50px; text-align: center; font-size: 12px; color: #aaa;">
            &copy; 2026 Student Project - Laravel Basic
        </div>
    </div>
</body>
</html>