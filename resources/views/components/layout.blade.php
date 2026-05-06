<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'لوحة التحكم' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6dd5ed, #2193b0);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            color: #333;
            direction: rtl;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(6px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            margin: 15px;
            padding: 10px 20px;
        }

        .navbar-brand {
            font-weight: bold;
            color: #ff6a00 !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* روابط المنيو */
        .nav-animated .nav-item {
            opacity: 0;
            transform: translateY(-10px);
            animation: slideFade 0.7s ease forwards;
        }

        .nav-animated .nav-item:nth-child(1) {
            animation-delay: 0.1s;
        }

        .nav-animated .nav-item:nth-child(3) {
            animation-delay: 0.2s;
        }

        .nav-animated .nav-item:nth-child(5) {
            animation-delay: 0.3s;
        }

        @keyframes slideFade {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* الرابط + خط الأنيميشن */
        .fancy-link {
            position: relative;
            padding-bottom: 5px;
            overflow: hidden;
            font-weight: 500;
            color: #2575fc !important;
            transition: all 0.3s ease;
            margin-left: 15px;
        }

        .fancy-link:hover {
            color: #ff6a00 !important;
            transform: translateY(-2px);
        }

        .fancy-link::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #ff6a00, #ee0979);
            transition: all 0.35s ease;
            transform: translateX(-50%);
            border-radius: 6px;
        }

        .fancy-link:hover::after {
            width: 80%;
            box-shadow: 0 0 8px rgba(255, 106, 0, 0.7);
        }

        /* الفاصل بين الروابط */
        .nav-divider {
            width: 2px;
            height: 20px;
            margin: 0 12px;
            background: linear-gradient(180deg, #ff6a00, #ee0979);
            border-radius: 3px;
            opacity: 0.8;
            align-self: center;
        }

        /* User info */
        .nav-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.7);
            padding: 6px 12px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .nav-user-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .nav-user-info span {
            font-weight: 600;
            color: #333;
        }

        .btn-logout {
            background: linear-gradient(45deg, #ff6a00, #ee0979);
            color: white;
            border: none;
            font-weight: bold;
            padding: 6px 14px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        /* Container */
        .container {
            background: rgba(255, 255, 255, 0.85);
            padding: 30px;
            border-radius: 25px;
            max-width: 1200px;
            margin: 20px auto;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        table {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
        }

        th,
        td {
            vertical-align: middle !important;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 0.9);
        }

        h2,
        h3 {
            color: #333;
            font-weight: bold;
        }

        .btn-primary {
            background: linear-gradient(45deg, #ff6a00, #ee0979);
            border: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 768px) {
            .nav-link {
                margin-left: 0;
                margin-bottom: 10px;
            }

            .nav-user-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .nav-divider {
                display: none;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container-fluid">

            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <img src="/images/logo.png" alt="Logo">
                لوحة التحكم العائلية
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 nav-animated">

                    <li class="nav-item">
                        <a class="nav-link fancy-link" href="{{ route('expenses.index') }}">المصروفات</a>
                    </li>

                    <div class="nav-divider"></div>

                    <li class="nav-item">
                        <a class="nav-link fancy-link" href="{{ route('wallet_contributions.index') }}">المساهمات في
                            المحفظة</a>
                    </li>

                    <div class="nav-divider"></div>

                    <li class="nav-item">
                        <a class="nav-link fancy-link" href="{{ route('personal_spending.index') }}">الإنفاق الشخصي</a>
                    </li>

                </ul>

                <div class="nav-user-info me-auto mb-2 mb-lg-0">
                    <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-logout">تسجيل الخروج</button>
                    </form>
                </div>

            </div>

        </div>
    </nav>

    <div class="container">
        {{ $slot }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
