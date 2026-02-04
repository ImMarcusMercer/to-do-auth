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
            display: flex;
            justify-content: flex-end;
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
            width: 50%;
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
        /* For cards in view tasks */
        .task-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .task-card {
            background: #f8fafc;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .task-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .task-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .edit-btn {
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
        }

    </style>
</head>
<body>

<nav>
    <a href="{{ route('tasks.index') }}">Tasks</a>
    <a href="/profile">Profile</a>

    <form action="/logout" method="POST" style="display:inline;">
        @csrf
        <button style="width:auto;">Logout</button>
    </form>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
