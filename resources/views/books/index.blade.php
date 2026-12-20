@extends('layouts.app')
@section('title', 'Books')
@section('content')
    @php
        $filterKeys = ['search', 'category', 'exclude', 'availability', 'year_from', 'year_to'];
        $activeFilters = collect(request()->only($filterKeys))->filter()->count();
    @endphp

    <div class="page-head">
        <div>
            <h1>Books</h1>
            <p class="muted">Browse the catalogue, filter by category and borrow what you like.</p>
        </div>
        @auth
            <a href="{{ route('books.create') }}" role="button">+ Add Book</a>
        @endauth
    </div>

    {{-- Category chips: quick filter --}}
    <div class="chips" aria-label="Quick category filter">
        <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}"
            @class(['chip', 'chip--active' => ! request('category')])>All</a>
        @foreach ($categories as $cat)
            <a href="{{ request()->fullUrlWithQuery(['category' => $cat->id, 'page' => null]) }}"
                @class(['chip', 'chip--active' => (string) request('category') === (string) $cat->id])>
                {{ $cat->name }} <span class="chip__count">{{ $cat->books_count }}</span>
            </a>
        @endforeach
    </div>

    {{-- Filter panel --}}
    <form method="GET" action="{{ route('books.index') }}" class="filters">
        <label class="filters__search">Search
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Title or author...">
        </label>

        <label>Category
            <select name="category">
                <option value="">All categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) request('category') === (string) $cat->id)>{{ $cat->name }}</option>
                @endforeach
                <option value="none" @selected(request('category') === 'none')>No category</option>
            </select>
        </label>

        <label>Hide category
            <select name="exclude">
                <option value="">Hide nothing</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) request('exclude') === (string) $cat->id)>Hide {{ $cat->name }}</option>
                @endforeach
            </select>
        </label>

        <label>Availability
            <select name="availability">
                <option value="">Any</option>
                <option value="available" @selected(request('availability') === 'available')>Available now</option>
                <option value="borrowed" @selected(request('availability') === 'borrowed')>Borrowed</option>
            </select>
        </label>

        <label>Year from
            <input type="number" name="year_from" value="{{ request('year_from') }}" placeholder="e.g. 1900">
        </label>

        <label>Year to
            <input type="number" name="year_to" value="{{ request('year_to') }}" placeholder="e.g. 2026">
        </label>

        <label>Sort by
            <select name="sort">
                <option value="title" @selected(request('sort', 'title') === 'title')>Title A-Z</option>
                <option value="title_desc" @selected(request('sort') === 'title_desc')>Title Z-A</option>
                <option value="year_desc" @selected(request('sort') === 'year_desc')>Newest year first</option>
                <option value="year_asc" @selected(request('sort') === 'year_asc')>Oldest year first</option>
                <option value="recent" @selected(request('sort') === 'recent')>Recently added</option>
            </select>
        </label>

        <div class="filters__actions">
            <button type="submit">Apply filters</button>
            @if ($activeFilters || request('sort'))
                <a href="{{ route('books.index') }}" role="button" class="outline secondary">Reset</a>
            @endif
        </div>
    </form>

    <p class="muted results-count">
        @if ($books->total())
            Showing {{ $books->firstItem() }}&ndash;{{ $books->lastItem() }} of {{ $books->total() }}
            {{ \Illuminate\Support\Str::plural('book', $books->total()) }}
            @if ($activeFilters)
                ({{ $activeFilters }} {{ \Illuminate\Support\Str::plural('filter', $activeFilters) }} active)
            @endif
        @endif
    </p>

    @if ($books->isEmpty())
        <article class="empty">
            <h3>No books found</h3>
            <p class="muted">Try removing a filter or searching for something else.</p>
            <a href="{{ route('books.index') }}" role="button" class="outline">Clear all filters</a>
        </article>
    @else
        <div class="book-grid">
            @foreach ($books as $book)
                <article class="book-card">
                    <a href="{{ route('books.show', $book) }}" class="book-card__cover" tabindex="-1">
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" loading="lazy">
                        @else
                            <div class="cover-placeholder">{{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}</div>
                        @endif
                    </a>

                    <div class="book-card__body">
                        <div class="book-card__top">
                            @if ($book->category)
                                <span class="badge">{{ $book->category->name }}</span>
                            @else
                                <span class="badge badge--muted">Uncategorized</span>
                            @endif
                            @if ($book->isAvailable())
                                <span class="status status--ok">Available</span>
                            @else
                                <span class="status status--out">Borrowed</span>
                            @endif
                        </div>

                        <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
                        <p class="muted">{{ $book->author }}@if ($book->year) &middot; {{ $book->year }}@endif</p>

                        <div class="book-card__actions">
                            @auth
                                @if ($book->isAvailable())
                                    <form method="POST" action="{{ route('books.borrow', $book) }}">
                                        @csrf
                                        <button type="submit" class="btn-sm">Borrow</button>
                                    </form>
                                @endif
                                <a href="{{ route('books.edit', $book) }}" role="button" class="outline secondary btn-sm">Edit</a>
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('books.destroy', $book) }}"
                                        onsubmit="return confirm('Delete this book?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="outline btn-sm btn-danger">Delete</button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="muted">Sign in to borrow</a>
                            @endauth
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $books->links('vendor.pagination.library') }}
    @endif
@endsection
