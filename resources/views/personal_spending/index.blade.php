<x-layout title="المصروفات الشخصية">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h1 class="page-title">المصروفات الشخصية</h1>
        <a href="{{ route('personal_spending.create') }}" class="btn animated-btn btn-primary">إضافة مصروف شخصي</a>
    </div>

    <x-table :headers="['#', 'الوصف', 'المبلغ', 'التاريخ', 'تمت الإضافة بواسطة', 'الإجراءات']">
        @forelse ($spendings as $spending)
            <tr>
                <th scope="row">{{ $spending->id }}</th>
                <td>{{ $spending->description }}</td>
                <td>{{ number_format($spending->amount, 2) }} $</td>
                <td>{{ \Carbon\Carbon::parse($spending->date)->format('Y-m-d') }}</td>
                <td>{{ $spending->user->name }}</td>
                <td class="d-flex actions-cell">
                    @if(auth()->id() === $spending->user_id || in_array(auth()->user()->role, ['father', 'mother']))
                        <a href="{{ route('personal_spending.edit', $spending) }}"
                           class="btn btn-sm animated-btn btn-warning action-btn">تعديل</a>
                    @endif

                    @if(auth()->user()->role === 'father')
                        <form action="{{ route('personal_spending.destroy', $spending) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm animated-btn btn-danger action-btn">حذف</button>
                        </form>
                    @endif

                    @if(auth()->id() !== $spending->user_id && auth()->user()->role === 'child')
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">لا توجد مصروفات شخصية.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-3">
        {{ $spendings->links() }}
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
        .btn-primary { background: linear-gradient(45deg, #ff6a00, #ee0979); color: #fff; border: none; }
        .btn-warning { background: linear-gradient(45deg, #f59f00, #ffba08); color: #fff; margin-left: 10px; border: none; }
        .btn-danger { background: linear-gradient(45deg, #ff3d3d, #ff6a6a); color: #fff; border: none; }

        /* تنسيق الجدول مع مسافات بين الخلايا */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 10px;
        }

        thead th {
            padding: 12px 15px;
            text-align: center;
            font-weight: 700;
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
            background: rgba(255, 255, 255, 0.95);
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        td.actions-cell { display: flex; justify-content: center; align-items: center; }
        .action-btn { width: 80px; height: 35px; }
        td.actions-cell .action-btn+.action-btn { margin-left: 8px; border-left: 1px solid rgba(0, 0, 0, 0.2); padding-left: 8px; }

        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .d-flex.justify-content-between { flex-direction: column; align-items: flex-start; gap: 15px; }
            thead th, tbody td { font-size: 0.9rem; padding: 10px; }
        }
    </style>
</x-layout>
