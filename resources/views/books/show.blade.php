@extends('layouts.app')
@section('title', $book->title)
@section('content')
    @php $loan = $book->activeBorrowing; @endphp

    <p><a href="{{ route('books.index') }}">&larr; Back to books</a></p>

    <article class="book-detail">
        <div class="book-detail__cover">
            @if ($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
            @else
                <div class="cover-placeholder cover-placeholder--lg">{{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}</div>
            @endif
        </div>

        <div class="book-detail__info">
            <div class="book-card__top">
                @if ($book->category)
                    <a href="{{ route('books.index', ['category' => $book->category_id]) }}" class="badge">{{ $book->category->name }}</a>
                @else
                    <span class="badge badge--muted">Uncategorized</span>
                @endif
                @if ($loan)
                    <span class="status status--out">Borrowed</span>
                @else
                    <span class="status status--ok">Available</span>
                @endif
            </div>

            <h1>{{ $book->title }}</h1>
            <p class="lead">by {{ $book->author }}</p>

            <dl class="facts">
                <div><dt>Year</dt><dd>{{ $book->year ?? 'Unknown' }}</dd></div>
                <div><dt>Category</dt><dd>{{ $book->category->name ?? 'None' }}</dd></div>
                <div>
                    <dt>Status</dt>
                    <dd>
                        @if ($loan)
                            Due back {{ $loan->due_at->format('M d, Y') }}
                            @if (auth()->check() && auth()->user()->isAdmin())
                                &middot; borrowed by {{ $loan->user->name }}
                            @endif
                        @else
                            On the shelf
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="book-card__actions">
                @auth
                    @if (! $loan)
                        <form method="POST" action="{{ route('books.borrow', $book) }}">
                            @csrf
                            <button type="submit">Borrow this book</button>
                        </form>
                    @elseif ($loan->user_id === auth()->id() || auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('borrowings.return', $loan) }}">
                            @csrf
                            <button type="submit">Return this book</button>
                        </form>
                    @endif
                    <a href="{{ route('books.edit', $book) }}" role="button" class="outline secondary">Edit</a>
                @else
                    <a href="{{ route('login') }}" role="button">Sign in to borrow</a>
                @endauth
            </div>
        </div>
    </article>
@endsection
