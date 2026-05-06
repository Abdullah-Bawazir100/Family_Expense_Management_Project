<x-layout title="{{ isset($showAll) && $showAll ? 'جميع مساهمات العائلة' : 'المساهمات في المحفظة' }}">
    <div
        class="d-flex justify-content-between {{ isset($showAll) && $showAll ? 'justify-content-center' : '' }} align-items-center mb-4 flex-wrap">
        <h1 class="page-title text-center">
            {{ isset($showAll) && $showAll ? 'جميع مساهمات العائلة' : 'المساهمات في المحفظة' }}
        </h1>
        @if(!isset($showAll) || !$showAll)
            <a href="{{ route('wallet_contributions.create') }}" class="btn animated-btn btn-primary">إضافة مساهمة</a>
        @endif
    </div>

    @php
        $tableHeaders = ['#', 'المبلغ', 'التاريخ', 'تمت الإضافة بواسطة'];
        if (!isset($showAll) || !$showAll) {
            $tableHeaders[] = 'الإجراءات';
        }
    @endphp

    <x-table :headers="$tableHeaders">
        @forelse ($contributions as $contribution)
            <tr>
                <th scope="row">{{ $contribution->id }}</th>
                <td>{{ number_format($contribution->amount, 2) }} $</td>
                <td>{{ $contribution->date->format('Y-m-d') }}</td>
                <td>{{ $contribution->user->name }}</td>
                @if(!isset($showAll) || !$showAll)
                    <td class="d-flex justify-content-center align-items-center">
                        @if(auth()->id() === $contribution->user_id || in_array(auth()->user()->role, ['father', 'mother']))
                            <a href="{{ route('wallet_contributions.edit', $contribution) }}"
                                class="btn btn-sm animated-btn btn-warning action-btn">تعديل</a>
                        @endif
                        @if(auth()->user()->role === 'father')
                            <form action="{{ route('wallet_contributions.destroy', $contribution) }}" method="POST"
                                class="d-inline ms-2">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm animated-btn btn-danger action-btn">حذف</button>
                            </form>
                        @endif
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ isset($showAll) && $showAll ? 4 : 5 }}" class="text-center">لا توجد مساهمات.</td>
            </tr>
        @endforelse
    </x-table>

    @if(isset($showAll) && $showAll)
        <div class="mt-4 d-flex justify-content-center">
            <div class="total-card p-3 rounded shadow-sm text-center">
                <h4 class="mb-2">مجموع جميع المساهمات</h4>
                <p class="fs-5 fw-bold">{{ number_format($totalAmount, 2) }} $</p>
            </div>
        </div>
    @endif

    <div class="mt-3">
        {{ $contributions->links() }}
    </div>

    <style>
        .page-title {
            color: #333;
            font-weight: bold;
            font-size: 2rem;
            margin-bottom: 10px;
            animation: fadeInDown 0.8s ease forwards;
        }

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

        .btn-primary {
            background: linear-gradient(45deg, #ff6a00, #ee0979);
            color: #fff;
            border: none;
        }

        .btn-warning {
            background: linear-gradient(45deg, #f59f00, #ffba08);
            color: #fff;
            margin-left: 10px;
            border: none;
        }

        .btn-danger {
            background: linear-gradient(45deg, #ff3d3d, #ff6a6a);
            color: #fff;
            border: none;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        tbody td {
            padding: 12px 15px;
            text-align: center;
        }

        tbody tr {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        td.actions-cell {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .action-btn {
            width: 80px;
            height: 35px;
        }

        .total-card {
            background: #fff7e6;
            border: 1px solid #ffd699;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .total-card h4 {
            margin: 0;
            color: #ff7a00;
            font-weight: bold;
        }

        .total-card p {
            margin: 5px 0 0 0;
            color: #333;
            font-size: 1.25rem;
            font-weight: 600;
        }

        @keyframes fadeInDown {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width:768px) {
            .d-flex.justify-content-between {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }

            thead th,
            tbody td {
                font-size: 0.9rem;
                padding: 10px;
            }
        }
    </style>
</x-layout>