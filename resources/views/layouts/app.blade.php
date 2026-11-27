<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MitsuyaKeyspeed') }}</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Laravel Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styling -->
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --background: #f4f7fc;
        }

        @media (max-width: 991.98px) {
            #mainNavbar .navbar-nav {
                flex-direction: row;
                align-items: center;
                gap: 8px;
                margin-left: 0 !important;
                margin-top: 12px;
            }

            #mainNavbar .d-flex {
                flex-direction: row;
                align-items: center;
                gap: 12px !important;
                margin-top: 12px !important;
            }

            #mainNavbar .user-name {
                white-space: nowrap;
            }

            #mainNavbar .logout-btn {
                white-space: nowrap;
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            background:
                radial-gradient(circle at 10% 10%, #dbeafe 0, transparent 38%),
                radial-gradient(circle at 90% 90%, #e0e7ff 0, transparent 38%),
                linear-gradient(135deg, #f8fafc, #edf3ff);
            min-height: 100vh;
        }

        /* NAVBAR */
        .main-navbar {
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }

        .brand-name {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--primary);
            text-decoration: none;
        }

        .navbar-brand:hover {
            color: var(--primary-dark);
        }

        .nav-dashboard {
            color: var(--text-main);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 10px;
            transition: 0.2s;
        }

        .nav-dashboard:hover {
            background: #eff6ff;
            color: var(--primary);
        }

        .user-name {
            color: var(--text-main);
            font-size: 14px;
            font-weight: 600;
        }

        .logout-btn {
            border: 1px solid #fee2e2;
            color: #dc2626;
            background: #fff;
            border-radius: 9px;
            padding: 8px 15px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .logout-btn:hover {
            color: #fff;
            background: #dc2626;
        }

        /* PAGE HEADER */
        .page-header {
            padding: 30px 0 24px;
        }

        .page-header h1 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--text-main);
        }

        .page-header p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 0;
        }

        /* MAIN CONTENT */
        .main-content {
            min-height: calc(100vh - 170px);
            padding-bottom: 50px;
        }

        /* FOOTER */
        .main-footer {
            border-top: 1px solid rgba(148, 163, 184, 0.2);
            color: var(--text-muted);
            font-size: 12px;
            padding: 20px 0;
            text-align: center;
        }

        @media (max-width: 576px) {
            .brand-name {
                font-size: 18px;
            }

            .page-header {
                padding: 24px 0 18px;
            }

            .page-header h1 {
                font-size: 21px;
            }

            .user-name {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION BAR -->
    <nav class="navbar navbar-expand-lg main-navbar sticky-top">
        <div class="container">

            <a class="navbar-brand brand-name" href="{{ route('dashboard') }}">
                MitsuyaKeyspeed
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <div class="navbar-nav flex-row align-items-center gap-2 ms-lg-5 me-auto mt-3 mt-lg-0">
                    <a class="nav-dashboard" href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </div>

                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0 flex-nowrap">

                    <span class="user-name">
                        {{ Auth::user()->nama_lengkap }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="logout-btn">
                            Logout
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </nav>

    <!-- PAGE HEADER -->
    @isset($header)
    <header class="page-header">
        <div class="container">
            {{ $header }}
        </div>
    </header>
    @endisset

    <!-- MAIN CONTENT -->
    <main class="main-content">
        {{ $slot }}
    </main>

    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="container">
            &copy; {{ date('Y') }} MitsuyaKeyspeed.
            All rights reserved.
        </div>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>