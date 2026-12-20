@extends('layouts.app')
@section('title', 'Loans')
@section('content')
    @php $isAdmin = auth()->user()->isAdmin(); @endphp

    <div class="page-head">
        <div>
            <h1>{{ $isAdmin ? 'All Loans' : 'My Loans' }}</h1>
            <p class="muted">Books are lent for {{ \App\Http\Controllers\BorrowingController::LOAN_DAYS }} days.
                You can hold up to {{ \App\Http\Controllers\BorrowingController::MAX_LOANS }} books at a time.</p>
        </div>
    </div>

    <div class="chips">
        @foreach (['active' => 'Active', 'overdue' => 'Overdue', 'returned' => 'Returned', 'all' => 'All'] as $key => $label)
            <a href="{{ route('borrowings.index', ['status' => $key]) }}" @class(['chip', 'chip--active' => $status === $key])>{{ $label }}</a>
        @endforeach
    </div>

    @if ($loans->isEmpty())
        <article class="empty">
            <h3>Nothing here</h3>
            <p class="muted">No loans match this filter.</p>
            <a href="{{ route('books.index') }}" role="button" class="outline">Browse books</a>
        </article>
    @else
        <div class="table-wrap">
            <table class="striped">
                <thead>
                    <tr>
                        <th>Book</th>
                        @if ($isAdmin)
                            <th>Borrower</th>
                        @endif
                        <th>Borrowed</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($loans as $loan)
                        <tr>
                            <td>
                                <a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a>
                                <br><small class="muted">{{ $loan->book->author }}</small>
                            </td>
                            @if ($isAdmin)
                                <td>{{ $loan->user->name }}</td>
                            @endif
                            <td>{{ $loan->borrowed_at->format('M d, Y') }}</td>
                            <td>{{ $loan->due_at->format('M d, Y') }}</td>
                            <td>
                                @if ($loan->isReturned())
                                    <span class="status status--ok">Returned {{ $loan->returned_at->format('M d') }}</span>
                                @elseif ($loan->isOverdue())
                                    <span class="status status--late">Overdue</span>
                                @else
                                    <span class="status status--out">Borrowed</span>
                                @endif
                            </td>
                            <td>
                                @unless ($loan->isReturned())
                                    <form method="POST" action="{{ route('borrowings.return', $loan) }}">
                                        @csrf
                                        <button type="submit" class="btn-sm">Return</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $loans->links('vendor.pagination.library') }}
    @endif
@endsection
