<x-layout title="View Personal Spending">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>View Personal Spending</h1>
        <div>
            @if(auth()->id() === $spending->user_id || in_array(auth()->user()->role, ['father', 'mother']))
                <a href="{{ route('personal_spending.edit', $spending) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('personal_spending.destroy', $spending) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete this spending?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            @endif
            <a href="{{ route('personal_spending.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Description</h5>
            <p class="card-text">{{ $spending->description }}</p>

            <h5 class="card-title">Amount</h5>
            <p class="card-text">${{ number_format($spending->amount, 2) }}</p>

            <h5 class="card-title">Date</h5>
            <p class="card-text">{{ $spending->date->format('Y-m-d') }}</p>

            <h5 class="card-title">Added By</h5>
            <p class="card-text">{{ $spending->user->name }}</p>
        </div>
    </div>
</x-layout>