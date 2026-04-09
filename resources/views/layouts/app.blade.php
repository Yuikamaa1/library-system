<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'Library Management System') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}"> <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"> <!-- Custom Stylesheet -->

    <style>
        :root {
            --primary-red: #A00000;
            --primary-yellow: #ffc340;
            --dark-gray: #1a1c1e;
            --sidebar-bg: #212529;
            --text-muted: #adb5bd;
            --bg-light: #f8f9fa;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        .admin-heading {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
        }

        .layout-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR MODERNIZATION */
        #sidebar {
            width: 280px;
            background-color: var(--sidebar-bg);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            transition: var(--transition-smooth);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        #sidebar .sidebar-header {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        #sidebar .sidebar-header span {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary-yellow);
            letter-spacing: -0.025em;
        }

        #sidebar .menu {
            padding: 1.5rem 0.75rem;
            flex: 1;
            overflow-y: auto;
        }

        #sidebar .menu li {
            margin-bottom: 0.5rem;
        }

        #sidebar .menu a {
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            font-weight: 500;
            transition: var(--transition-smooth);
        }

        #sidebar .menu a i {
            width: 20px;
            height: 20px;
        }

        #sidebar .menu a:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        #sidebar .menu a.active {
            background-color: var(--primary-yellow);
            color: #000;
            box-shadow: 0 4px 12px rgba(255, 195, 64, 0.3);
        }

        #sidebar .menu a.active i {
            color: #000;
        }

        #sidebar .auth {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(0, 0, 0, 0.1);
        }

        .user-profile-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff !important;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            width: 100%;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition-smooth);
            margin-bottom: 0.75rem;
        }

        .user-profile-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .logout-btn {
            color: #ff6b6b !important;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            width: 100%;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition-smooth);
            border-radius: 0.75rem;
        }

        .logout-btn:hover {
            background: rgba(255, 107, 107, 0.1);
        }

        /* MAIN CONTENT */
        #main-wrapper {
            flex: 1;
            margin-left: 280px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #main-content {
            padding: 2.5rem;
            flex: 1;
            background-color: #fcfcfc;
            border-top-left-radius: 2rem;
            margin-top: 0;
            position: relative;
            z-index: 10;
        }

        .content-bg-accent {
            position: fixed;
            top: 0;
            right: 0;
            width: calc(100% - 280px);
            height: 200px;
            background-color: var(--primary-yellow);
            z-index: 5;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #main-wrapper {
                margin-left: 0;
            }

            .content-bg-accent {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="layout-wrapper">
        <!-- SIDEBAR -->
        <nav id="sidebar">
            <div class="sidebar-header"
                style="padding: 1.5rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.05); margin-bottom: 0.5rem; justify-content: center;">
                <img src="{{ asset('images/logo.jpeg') }}" alt="LibraCore Logo"
                    style="height: 140px; width: auto; object-fit: contain; max-width: 100%border-radius: 20%;">
            </div>

            <ul class="menu list-unstyled">
                <li>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i data-lucide="layout-dashboard"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('students.index') }}"
                        class="{{ request()->routeIs('students.index') ? 'active' : '' }}">
                        <i data-lucide="users"></i>
                        <span>Students</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('teachers.index') }}"
                        class="{{ request()->routeIs('teachers.index') ? 'active' : '' }}">
                        <i data-lucide="user-plus"></i>
                        <span>Teachers</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('books.index') }}"
                        class="{{ request()->routeIs('books.index') ? 'active' : '' }}">
                        <i data-lucide="book"></i>
                        <span>Books</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reports.index') }}"
                        class="{{ request()->routeIs('reports.index') ? 'active' : '' }}">
                        <i data-lucide="book-open"></i>
                        <span>Available Books</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('book_issue.index') }}"
                        class="{{ request()->routeIs('book_issue.index') ? 'active' : '' }}">
                        <i data-lucide="clipboard-list"></i>
                        <span>Issued Books</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings') ? 'active' : '' }}">
                        <i data-lucide="settings"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>

            <div class="auth p-3 border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                <a href="{{ route('change_password_view') }}" class="user-profile-btn">
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="user-circle"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                </a>

                <a href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();"
                    class="logout-btn">
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="log-out" style="width: 20px;"></i>
                        <span>Log Out</span>
                    </div>
                </a>

                <form method="POST" id="logoutForm" action="{{ route('logout') }}" style="display: none;">
                    @csrf
                </form>
            </div>
        </nav>
        <!-- /SIDEBAR -->

        <!-- MAIN WRAPPER -->
        <div id="main-wrapper">
            <div class="content-bg-accent"></div>
            <main id="main-content">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>

</html>