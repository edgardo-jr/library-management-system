@extends('layouts.app')
@section('title', 'Categories')
@section('content')
    <div class="page-head">
        <div>
            <h1>Categories</h1>
            <p class="muted">Categories power the filters on the book list. Deleting one keeps its books (they become uncategorized).</p>
        </div>
    </div>

    <article>
        <form method="POST" action="{{ route('categories.store') }}" class="inline-form">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="New category name"
                @error('name') aria-invalid="true" @enderror>
            <button type="submit">Add category</button>
        </form>
        @error('name')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </article>

    <div class="table-wrap">
        <table class="striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Books</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td><a href="{{ route('books.index', ['category' => $category->id]) }}">{{ $category->name }}</a></td>
                        <td>{{ $category->books_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                onsubmit="return confirm('Delete this category? Its books will become uncategorized.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="outline btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
