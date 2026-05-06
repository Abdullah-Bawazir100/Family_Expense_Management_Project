<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل حساب جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            overflow: hidden;
            background: #6dd5ed;
            position: relative;
            direction: rtl;
        }

        /* أمواج البحر */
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

        /* كارد التسجيل */
        .register-card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 25px;
            padding: 25px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .register-card::before,
        .register-card::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            z-index: 0;
        }

        .register-card::before {
            width: 120px;
            height: 120px;
            background: rgba(255, 106, 0, 0.2);
            top: -60px;
            right: -60px;
        }

        .register-card::after {
            width: 200px;
            height: 200px;
            background: rgba(37, 117, 252, 0.2);
            bottom: -100px;
            left: -100px;
        }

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
            height: auto;
            border-radius: 50%;
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            position: relative;
            z-index: 1;
        }

        /* حقول الإدخال */
        .form-control {
            border-radius: 12px;
            padding: 10px 12px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(0, 0, 0, 0.15);
            color: #333;
            transition: all 0.3s ease;
            backdrop-filter: blur(4px);
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 8px rgba(37, 117, 252, 0.5);
            background: rgba(255, 255, 255, 1);
            color: #000;
        }

        /* زر التسجيل باللون البرتقالي المموج */
        .btn-success {
            background: linear-gradient(45deg, #ff6a00, #ee0979);
            border: none;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
            font-weight: bold;
        }

        .btn-success::after {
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

        .btn-success:hover::after {
            left: 0;
        }

        .btn-success:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        /* رابط تسجيل الدخول */
        .login-link {
            color: #2575fc;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
        }

        .login-link:hover {
            background: rgba(37, 117, 252, 0.1);
            color: #6a11cb;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .form-check-label {
            color: #333;
            font-size: 14px;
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

    <div class="register-card">
        <div class="logo">
            <img src="/images/logo.png" alt="Logo">
        </div>
        <h3>تسجيل حساب جديد</h3>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">الاسم الكامل</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" class="form-control">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">الدور</label>
                <select name="role" class="form-control">
                    <option value="">اختر الدور</option>
                    <option value="father" {{ old('role') == 'father' ? 'selected' : '' }}>أب</option>
                    <option value="mother" {{ old('role') == 'mother' ? 'selected' : '' }}>أم</option>
                    <option value="child" {{ old('role') == 'child' ? 'selected' : '' }}>أبن</option>
                </select>
                @error('role')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-success w-100">تسجيل</button>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="login-link">هل لديك حساب بالفعل؟ تسجيل الدخول</a>
            </div>

        </form>
    </div>

</body>

</html>