
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'RestoArea')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8f7f2;
            color: #263b32;
        }

        header {
            background: #173d35;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        nav {
            display: flex;
            gap: 25px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #c5d8c5;
        }

        .container {
            width: 85%;
            max-width: 1100px;
            margin: 45px auto;
        }

        h1, h2 {
            color: #173d35;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        label {
            font-weight: bold;
        }

        button, .btn {
            display: inline-block;
            background: #173d35;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover, .btn:hover {
            background: #285b4d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #173d35;
            color: white;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e5e5;
        }

        .success {
            color: #176b39;
            background: #e5f4e9;
            padding: 12px;
            border-radius: 6px;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #65756d;
        }
    </style>
</head>

<body>

<header>
    <h2>RestoArea</h2>

    <nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('restaurants.index') }}">Restaurants</a>

    @if(auth()->check() && auth()->user()->is_admin)
        <a href="{{ route('restaurants.create') }}">Add Restaurant</a>

        <form action="{{ route('admin.logout') }}" method="POST" style="display: inline; margin: 0; padding: 0;">
    @csrf
    <button type="submit" style="
        background: none;
        border: none;
        color: white;
        font-size: inherit;
        font-family: inherit;
        cursor: pointer;
        padding: 0;
        margin: 0;
    ">
        Logout
    </button>
</form>
    @else
        <a href="{{ route('admin.login') }}">Admin Login</a>
    @endif
</nav>
</header>

<main class="container">
    @yield('content')
</main>

<footer>
    © {{ date('Y') }} RestoArea - All Rights Reserved
</footer>

</body>
</html>
