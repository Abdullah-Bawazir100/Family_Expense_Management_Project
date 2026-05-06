<x-layout title="تعديل مصروف شخصي">
    <div class="container py-4" style="max-width: 600px;">
        <h1 class="form-title mb-4">تعديل مصروف شخصي</h1>

        <form action="{{ route('personal_spending.update', $personalSpending->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="description" class="form-label">الوصف</label>
                <input type="text" name="description" id="description"
                    value="{{ old('description', $personalSpending->description) }}"
                    class="form-control @error('description') is-invalid @enderror" required>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">المبلغ</label>
                <input type="number" step="0.01" name="amount" id="amount"
                    value="{{ old('amount', $personalSpending->amount) }}"
                    class="form-control @error('amount') is-invalid @enderror" required>
                @error('amount')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">التاريخ</label>
                <input type="date" name="date" id="date"
                    value="{{ old('date', $personalSpending->date->format('Y-m-d')) }}"
                    class="form-control @error('date') is-invalid @enderror" required>
                @error('date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between mt-4 flex-wrap gap-2">
                <button type="submit" class="btn animated-btn btn-warning w-100">تعديل</button>
                <a href="{{ route('personal_spending.index') }}" class="btn animated-btn btn-secondary w-100">إلغاء</a>
            </div>
        </form>
    </div>

    <style>
        /* عنوان الصفحة */
        .form-title {
            color: #333;
            font-weight: bold;
            font-size: 2rem;
            text-align: center;
            animation: fadeInDown 0.8s ease forwards;
        }

        /* Animation للعناوين */
        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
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

        /* الأزرار مع Animation */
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
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        /* ألوان الأزرار */
        .btn-warning { background: linear-gradient(45deg, #f59f00, #ffba08); color: #fff; border: none; }
        .btn-secondary { background: linear-gradient(45deg, #6c757d, #adb5bd); color: #fff; border: none; }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .d-flex.justify-content-between { flex-direction: column; gap: 10px; }
        }
    </style>
</x-layout>
