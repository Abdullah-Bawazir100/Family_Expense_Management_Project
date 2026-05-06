<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
            background: #6dd5ed;
            /* Base color of water */
            position: relative;
            direction: rtl;
        }

        /* ----- موجات متحركة ----- */
        .waves {
            position: absolute;
            bottom: 0;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml;utf8,<svg width="1440" height="560" xmlns="http://www.w3.org/2000/svg"><path fill="%23ffffff" d="M0,320 C360,400 1080,240 1440,320 L1440,560 L0,560 Z"/></svg>') repeat-x;
            background-size: cover;
            animation: waveAnimation 8s linear infinite;
            opacity: 0.5;
            z-index: -1;
        }

        .waves:nth-child(2) {
            animation: waveAnimation 10s linear infinite reverse;
            opacity: 0.3;
        }

        @keyframes waveAnimation {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* ----- كارد تسجيل الدخول ----- */
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 25px;
            padding: 40px 30px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .login-card::before,
        .login-card::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            z-index: 0;
        }

        .login-card::before {
            width: 120px;
            height: 120px;
            background: rgba(255, 106, 0, 0.2);
            top: -60px;
            right: -60px;
        }

        .login-card::after {
            width: 200px;
            height: 200px;
            background: rgba(238, 9, 121, 0.2);
            bottom: -100px;
            left: -100px;
        }

        /* ----- شعار ----- */
        /* شعار */
        .logo {
            width: 150px;
            height: 100px;
            background: linear-gradient(135deg, #f8f9fa, #e2eef1);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px auto;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }


        .logo img {
            width: 130%;
            /* الصورة أصغر داخل الدائرة */
        }

        h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            position: relative;
            z-index: 1;
        }

        /* ----- حقول الإدخال مع ألوان جديدة لتتناسب مع الخلفية ----- */
        .form-control {
            border-radius: 12px;
            padding: 10px 12px;
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #333;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .form-control:focus {
            border-color: #00c6ff;
            box-shadow: 0 0 10px rgba(0, 198, 255, 0.5);
            background: rgba(255, 255, 255, 0.75);
            color: #000;
        }

        /* ----- الأزرار مع تأثير Hover ----- */
        .btn-primary {
            background: linear-gradient(45deg, #ff6a00, #ee0979);
            border: none;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-primary::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
            z-index: 2;
        }

        .btn-primary:hover::after {
            left: 0;
        }

        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .register-link {
            color: #2575fc;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
        }

        .register-link:hover {
            background: rgba(37, 117, 252, 0.1);
            color: #6a11cb;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .alert {
            font-size: 14px;
        }
    </style>
</head>

<body>

    <!-- الأمواج -->
    <div class="waves"></div>
    <div class="waves"></div>

    <div class="login-card">
        <div class="logo"><img src="/images/logo.png" alt=""></div>
        <h3>تسجيل الدخول</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">كلمة المرور</label>
                <input type="password" name="password" class="form-control">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label for="remember" class="form-check-label">تذكرني</label>
            </div>
            <button class="btn btn-primary w-100">تسجيل الدخول</button>
            <div class="text-center mt-3">
                <a href="{{ route('register') }}" class="register-link">إنشاء حساب جديد</a>
            </div>
        </form>
    </div>

</body>

</html>