@extends('layouts.app')
@section('title', 'Add a Book')
@section('content')
    <div class="page-head">
        <h1>Add a Book</h1>
        <a href="{{ route('books.index') }}" role="button" class="outline secondary">&larr; Back</a>
    </div>

    <article>
        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
            @csrf
            @include('books._form', ['book' => null])
            <button type="submit">Save</button>
        </form>
    </article>
@endsection
