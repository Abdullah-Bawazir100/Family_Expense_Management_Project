<x-layout title="Expense Details">
    <h1>Expense Details</h1>
    <dl class="row">
        <dt class="col-sm-3">Description:</dt>
        <dd class="col-sm-9">{{ $expense->description }}</dd>

        <dt class="col-sm-3">Amount:</dt>
        <dd class="col-sm-9">${{ number_format($expense->amount, 2) }}</dd>

        <dt class="col-sm-3">Date:</dt>
        <dd class="col-sm-9">{{ $expense->date->format('Y-m-d') }}</dd>

        <dt class="col-sm-3">Added By:</dt>
        <dd class="col-sm-9">{{ $expense->user->name }}</dd>
    </dl>

    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Back to List</a>
</x-layout>