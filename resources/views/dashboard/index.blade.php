<x-layout title="لوحة التحكم">
    <div class="container py-4">

        <!-- قسم الترحيب -->
        <div class="welcome-section text-center">
            <h1>مرحبًا، {{ auth()->user()->name }}!</h1>
            <p>أنت مسجل الدخول كـ <strong>{{ auth()->user()->role }}</strong>.</p>
        </div>

        <!-- الأزرار -->
        <div class="row g-3 mt-4">
            <div class="col-md-3">
                <a href="{{ route('expenses.index') }}" class="btn animated-btn w-100 py-3 btn-primary">
                    إدارة المصروفات
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('wallet_contributions.index') }}" class="btn animated-btn w-100 py-3 btn-success">
                    المساهمات في المحفظة
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('personal_spending.index') }}" class="btn animated-btn w-100 py-3 btn-warning">
                    المصروفات الشخصية
                </a>
            </div>
           <div class="col-md-3">
                <a href="{{ route('wallet_contributions.index', ['all' => 1]) }}" class="btn btn-info w-100 py-3 animated-btn">
                    عرض جميع مساهمات العائلة
                </a>
            </div>

        </div>
    </div>

    <style>
        /* قسم الترحيب */
        .welcome-section {
            margin: 60px 0;
            padding: 30px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 25px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 1s ease forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .welcome-section h1 {
            font-size: 2.5rem;
            color: #333;
            font-weight: bold;
            margin-bottom: 15px;
            animation: fadeIn 1s ease forwards;
        }

        .welcome-section p {
            font-size: 1.2rem;
            color: #555;
            animation: fadeIn 1.2s ease forwards;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        /* أزرار متناسقة مع صفحة التسجيل */
        .animated-btn {
            font-weight: bold;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .animated-btn::after {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
            z-index: 1;
        }

        .animated-btn:hover::after {
            left: 0;
        }

        .animated-btn:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        /* ألوان الأزرار */
        .btn-primary {
            background: linear-gradient(45deg, #ff6a00, #ee0979);
            border: none;
            color: #fff;
        }

        .btn-success {
            background: linear-gradient(45deg, #37b24d, #74c69d);
            border: none;
            color: #fff;
        }

        .btn-warning {
            background: linear-gradient(45deg, #f59f00, #ffba08);
            border: none;
            color: #fff;
        }

        .btn-info {
            background: linear-gradient(45deg, #1c7ed6, #74c0fc);
            border: none;
            color: #fff;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .welcome-section {
                margin: 40px 10px;
                padding: 20px;
            }

            .welcome-section h1 {
                font-size: 2rem;
            }

            .welcome-section p {
                font-size: 1rem;
            }
        }
    </style>
</x-layout>