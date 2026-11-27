
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MitsuyaKeyspeed') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text-main: #172b4d;
            --text-muted: #64748b;
        }

        /* GLOBAL RESET */
        * {
            box-sizing: border-box;
        }

        /* HIDE SCROLLBAR */
        html,
        body {
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }

        html::-webkit-scrollbar,
        body::-webkit-scrollbar,
        *::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        /* BODY */
        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;

            background:
                radial-gradient(circle at 10% 10%, #dbeafe 0, transparent 35%),
                radial-gradient(circle at 90% 90%, #e0e7ff 0, transparent 35%),
                #f8fafc;
        }

        /* AUTH WRAPPER */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .auth-content {
            width: 100%;
            max-width: 520px;
        }

        /* REGISTER */
        body:has(.register-container) .auth-content {
            max-width: 620px;
        }

        .register-container .form-control {
            width: 100%;
        }

        .register-container .form-label {
            display: block;
            margin-bottom: 7px;
        }

        .register-container h5 {
            color: var(--text-main);
            font-size: 16px;
        }

        .register-container .form-text {
            color: var(--text-muted);
        }

        /* LOGIN */
        .login-container .form-label {
            display: block;
            margin-bottom: 8px;
        }

        .login-container .form-control {
            display: block;
            width: 100%;
            min-height: 46px;
        }

        .login-container .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .login-container .form-check-input {
            margin: 0;
            width: 17px;
            height: 17px;
            cursor: pointer;
        }

        .login-container .btn-primary {
            width: 100%;
            min-height: 48px;
            color: #fff;
        }

        /* BRAND */
        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-name {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--primary);
        }

        .brand-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 5px;
        }

        /* GLASS CARD */
        .auth-card {
            background: rgba(255, 255, 255, 0.22);

            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);

            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 22px;

            padding: 32px;

            box-shadow:
                0 8px 32px rgba(31, 38, 135, 0.10),
                inset 0 1px 1px rgba(255, 255, 255, 0.8),
                inset 0 -1px 1px rgba(255, 255, 255, 0.2);
        }

        .auth-card h2 {
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -0.7px;
        }

        /* FORM */
        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
        }

        .form-control {
            border: 1px solid #dbe2ea;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        /* BUTTON */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            border-radius: 10px;
            padding: 12px 18px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* LINKS */
        .auth-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 576px) {
            .auth-content {
                max-width: 100%;
            }

            body:has(.register-container) .auth-content {
                max-width: 100%;
            }

            .auth-card {
                padding: 24px 20px;
            }

            .brand-name {
                font-size: 23px;
            }

            .auth-wrapper {
                padding: 24px 16px;
            }
        }
    </style>
</head>

<body>

    <main class="auth-wrapper">
        <div class="auth-content">

            <div class="brand">
                <div class="brand-name">MitsuyaKeyspeed</div>

                <div class="brand-subtitle">
                    Modern Authentication Experience
                </div>
            </div>

            <div class="auth-card">
                {{ $slot }}
            </div>

            <div class="text-center mt-4">
                <small class="text-secondary">
                    &copy; {{ date('Y') }} MitsuyaKeyspeed. All rights reserved.
                </small>
            </div>

        </div>
    </main>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
