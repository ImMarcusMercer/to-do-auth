<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
        }
        nav {
            background: #1e293b;
            color: white;
            padding: 15px;
        }
        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }
        .container {
            width: 80%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
        input, button {
            padding: 10px;
            width: 100%;
            margin-bottom: 10px;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
@auth
<nav>
    <a href="/tasks">Tasks</a>
    <a href="/profile">Profile</a>

    <form action="/logout" method="POST" style="display:inline;">
        @csrf
        <button style="width:auto;">Logout</button>
    </form>
</nav>
@endauth
<div class="container">
    @yield('content')
</div>

</body>
</html>
