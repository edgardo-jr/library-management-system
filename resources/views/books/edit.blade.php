@extends('layouts.app')
@section('title', 'Edit ' . $book->title)
@section('content')
    <div class="page-head">
        <h1>Edit a Book</h1>
        <a href="{{ route('books.show', $book) }}" role="button" class="outline secondary">&larr; Back</a>
    </div>

    <article>
        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('books._form', ['book' => $book])
            <button type="submit">Update</button>
        </form>
    </article>
@endsection
