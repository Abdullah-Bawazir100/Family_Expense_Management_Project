<x-layout title="المصروفات">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h1 class="page-title">المصروفات</h1>
        @if(auth()->user()->role === 'father')
            <a href="{{ route('expenses.create') }}" class="btn animated-btn btn-primary">إضافة مصروف</a>
        @endif
    </div>

    <x-table :headers="['#', 'الوصف', 'المبلغ', 'التاريخ', 'تمت الإضافة بواسطة', 'الإجراءات']">
        @forelse ($expenses as $expense)
            <tr>
                <th scope="row">{{ $expense->id }}</th>
                <td>{{ $expense->description }}</td>
                <td>{{ number_format($expense->amount, 2) }} $</td>
                <td>{{ $expense->date->format('Y-m-d') }}</td>
                <td>{{ $expense->user->name }}</td>
                <td class="d-flex actions-cell">
                    @if(auth()->user()->role === 'father')
                        <a href="{{ route('expenses.edit', $expense) }}"
                            class="btn btn-sm animated-btn btn-warning action-btn">تعديل</a>
                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm animated-btn btn-danger action-btn">حذف</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">لا توجد مصروفات.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-3">
        {{ $expenses->links() }}
    </div>

    <style>
        /* عنوان الصفحة */
        .page-title {
            color: #333;
            font-weight: bold;
            font-size: 2rem;
            margin-bottom: 10px;
            animation: fadeInDown 0.8s ease forwards;
        }

        /* Animation للعناوين */
        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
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

        .animated-btn:hover::after { left: 0; }
        .animated-btn:hover { transform: translateY(-2px) scale(1.03); box-shadow: 0 6px 15px rgba(0,0,0,0.25); }

        /* ألوان الأزرار */
        .btn-primary { background: linear-gradient(45deg, #ff6a00, #ee0979); color: #fff; border: none; }
        .btn-warning { background: linear-gradient(45deg, #f59f00, #ffba08); color: #fff; margin-left: 10px; border: none; }
        .btn-danger { background: linear-gradient(45deg, #ff3d3d, #ff6a6a); color: #fff; border: none; }

        /* تنسيق الجدول مثل جدول عرض المساهمات */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 10px; /* مسافات أفقية وعمودية */
        }

        thead th {
            padding: 12px 15px;
            text-align: center;
            font-weight: bold;
            font-size: 1rem;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 3px solid #f7caa1;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        tbody td {
            padding: 12px 15px;
            text-align: center;
        }

        tbody tr {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            transition: all 0.3s ease;
            border-radius: 10px;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* أزرار الإجراءات بحجم ثابت ومتساوية مع خط فاصل */
        td.actions-cell { display: flex; justify-content: center; align-items: center; }
        .action-btn { width: 80px; height: 35px; }
        td.actions-cell .action-btn+.action-btn { margin-left: 8px; border-left: 1px solid rgba(0,0,0,0.2); padding-left: 8px; }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .d-flex.justify-content-between { flex-direction: column; align-items: flex-start; gap: 15px; }
            thead th, tbody td { font-size: 0.9rem; padding: 10px; }
        }
    </style>
</x-layout>
