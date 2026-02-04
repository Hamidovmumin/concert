<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Admin Panel')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ===== HEADER ===== */
        .top-header {
            background-color: #007bff;
            color: #fff;
            padding: 10px 0;
        }

        .navbar {
            display: flex;
            justify-content: center;
        }

        .container {
            width: 90%;
            margin: 0 auto;
        }

        .menu {
            list-style: none;
            display: flex;
            gap: 20px;
            padding: 0;
            margin: 0;
            align-items: center;
        }

        .menu a {
            color: #fff;
            text-decoration: none;
            padding: 8px 12px;
        }

        /* ===== LAYOUT ===== */
        .main-wrapper {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 230px;
            background-color: #343a40;
            color: #fff;
            padding: 20px;
        }

        .sidebar h4 {
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 5px;
        }

        .sidebar ul li a:hover {
            background-color: rgba(255,255,255,0.15);
        }

        /* ===== CONTENT ===== */
        .content-area {
            flex: 1;
            background-color: #f0f0f0;
            padding: 25px;
        }

        /* ===== BUTTON ===== */
        button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            background-color: #dc3545;
            color: #fff;
            cursor: pointer;
        }
    </style>
</head>

<body>

<!-- ===== HEADER ===== -->
<header class="top-header">
    <nav class="navbar">
        <div class="container">
            <ul class="menu">
                <li>👑 Admin Panel</li>
                <li><a href="#">Profile</a></li>
                <li>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
</header>

<!-- ===== BODY ===== -->
<div class="main-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">
       @include('admin.sidebar')
    </aside>

    <!-- CONTENT -->
    <main class="content-area">
        @yield('content')
    </main>

</div>

</body>
</html>
