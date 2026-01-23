<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }
        header {
            background: #2c3e50;
            color: white;
            padding: 15px;
        }
        .container {
            display: flex;
        }
        .sidebar {
            width: 220px;
            background: #34495e;
            min-height: 100vh;
            color: white;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #2c3e50;
        }
        .content {
            padding: 20px;
            width: 100%;
        }
        .logout {
            float: right;
        }
    </style>
</head>
<body>

<header>
    <span>Admin Dashboard</span>

    <form class="logout" action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<div class="container">
    <div class="sidebar">
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('admin.users') }}">👤 Kelola Pengguna</a>
        <a href="{{ route('admin.roles') }}">🔐 Hak Akses</a>
        <a href="{{ route('admin.backup') }}">💾 Backup Data</a>
    </div>

    <div class="content">
        @yield('content')
    </div>
</div>

</body>
</html>
