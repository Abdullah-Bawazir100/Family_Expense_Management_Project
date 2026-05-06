<x-layout title="Contribution Details">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Contribution Details</h1>
        <a href="{{ route('wallet_contributions.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <p><strong>ID:</strong> {{ $walletContribution->id }}</p>
            <p><strong>Amount:</strong> ${{ number_format($walletContribution->amount, 2) }}</p>
            <p><strong>Date:</strong> {{ $walletContribution->date->format('Y-m-d') }}</p>
            <p><strong>Added By:</strong> {{ $walletContribution->user->name }}</p>

            <div class="mt-3">
                @if (auth()->id() === $walletContribution->user_id || in_array(auth()->user()->role, ['father', 'mother']))
                    <a href="{{ route('wallet_contributions.edit', $walletContribution) }}" class="btn btn-warning">Edit</a>

                    <form action="{{ route('wallet_contributions.destroy', $walletContribution) }}" method="POST"
                        class="d-inline" onsubmit="return confirm('Delete this contribution?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                @endif
            </div>

        </div>
    </div>

</x-layout>