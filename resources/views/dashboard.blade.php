@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="page-head">
        <div>
            <h1>Dashboard</h1>
            <p class="muted">Hello, {{ auth()->user()->name }}! Here is what is happening in the library.</p>
        </div>
        <a href="{{ route('books.index') }}" role="button" class="outline">Browse books</a>
    </div>

    {{-- Stat cards --}}
    <div class="stats">
        <a href="{{ route('books.index') }}" class="stat">
            <span class="stat__num">{{ $stats['books'] }}</span>
            <span class="stat__label">Total books</span>
        </a>
        <a href="{{ route('books.index', ['availability' => 'available']) }}" class="stat stat--green">
            <span class="stat__num">{{ $stats['available'] }}</span>
            <span class="stat__label">Available</span>
        </a>
        <a href="{{ route('books.index', ['availability' => 'borrowed']) }}" class="stat stat--amber">
            <span class="stat__num">{{ $stats['borrowed'] }}</span>
            <span class="stat__label">Borrowed</span>
        </a>
        <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}" class="stat stat--red">
            <span class="stat__num">{{ $stats['overdue'] }}</span>
            <span class="stat__label">Overdue</span>
        </a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('categories.index') }}" class="stat">
                <span class="stat__num">{{ $stats['categories'] }}</span>
                <span class="stat__label">Categories</span>
            </a>
            <div class="stat">
                <span class="stat__num">{{ $stats['members'] }}</span>
                <span class="stat__label">Members</span>
            </div>
        @endif
    </div>

    <div class="dash-grid">
        {{-- Books per category --}}
        <article>
            <header><strong>Books per category</strong></header>
            <ul class="bars">
                @foreach ($byCategory as $cat)
                    <li>
                        <a href="{{ route('books.index', ['category' => $cat->id]) }}" class="bars__label">{{ $cat->name }}</a>
                        <div class="bar"><span style="width: {{ round($cat->books_count / $maxCount * 100) }}%"></span></div>
                        <span class="bars__value">{{ $cat->books_count }}</span>
                    </li>
                @endforeach
                @if ($uncategorized > 0)
                    <li>
                        <a href="{{ route('books.index', ['category' => 'none']) }}" class="bars__label">Uncategorized</a>
                        <div class="bar bar--muted"><span style="width: {{ round($uncategorized / $maxCount * 100) }}%"></span></div>
                        <span class="bars__value">{{ $uncategorized }}</span>
                    </li>
                @endif
            </ul>
        </article>

        {{-- My current loans --}}
        <article>
            <header><strong>My current loans</strong></header>
            @forelse ($myLoans as $loan)
                <div class="row">
                    <div>
                        <a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a>
                        <br>
                        <small class="{{ $loan->isOverdue() ? 'text-red' : 'muted' }}">
                            {{ $loan->isOverdue() ? 'Overdue since' : 'Due' }} {{ $loan->due_at->format('M d, Y') }}
                        </small>
                    </div>
                    <form method="POST" action="{{ route('borrowings.return', $loan) }}">
                        @csrf
                        <button type="submit" class="outline btn-sm">Return</button>
                    </form>
                </div>
            @empty
                <p class="muted">You have no borrowed books. <a href="{{ route('books.index', ['availability' => 'available']) }}">Find one to borrow</a>.</p>
            @endforelse
        </article>

        {{-- Recently added --}}
        <article>
            <header><strong>Recently added</strong></header>
            @foreach ($recentBooks as $book)
                <div class="row">
                    <div>
                        <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                        <br><small class="muted">{{ $book->author }}</small>
                    </div>
                    @if ($book->category)
                        <span class="badge">{{ $book->category->name }}</span>
                    @endif
                </div>
            @endforeach
        </article>

        {{-- Most borrowed --}}
        <article>
            <header><strong>Most borrowed</strong></header>
            @forelse ($popularBooks as $book)
                <div class="row">
                    <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                    <span class="badge badge--muted">{{ $book->borrowings_count }}&times;</span>
                </div>
            @empty
                <p class="muted">No loans yet.</p>
            @endforelse
        </article>
    </div>

    {{-- Admin only: overdue list --}}
    @if (auth()->user()->isAdmin() && $overdueLoans->isNotEmpty())
        <article class="overdue-box">
            <header><strong>&#9888; Overdue books</strong></header>
            @foreach ($overdueLoans as $loan)
                <div class="row">
                    <div>
                        <a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a>
                        <br><small class="muted">{{ $loan->user->name }}</small>
                    </div>
                    <small class="text-red">due {{ $loan->due_at->diffForHumans() }}</small>
                </div>
            @endforeach
        </article>
    @endif
@endsection
