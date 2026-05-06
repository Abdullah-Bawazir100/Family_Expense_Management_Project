<x-layout title="جميع مساهمات العائلة">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">جميع مساهمات العائلة</h1>
    </div>

    <x-table :headers="['#', 'المبلغ', 'التاريخ', 'تمت الإضافة بواسطة']">
        @forelse ($contributions as $contribution)
            <tr>
                <th scope="row">{{ $contribution->id }}</th>
                <td>{{ number_format($contribution->amount, 2) }} $</td>
                <td>{{ $contribution->date->format('Y-m-d') }}</td>
                <td>{{ $contribution->user->name }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">لا توجد مساهمات.</td>
            </tr>
        @endforelse
    </x-table>

    <div class="mt-3">
        <strong>إجمالي المساهمات: {{ number_format($total, 2) }} $</strong>
    </div>

    <div class="mt-3">
        {{ $contributions->links() }}
    </div>
</x-layout>
