
@extends('layouts.app')

@section('title', 'Add Book')

@section('content')

<h1>Add Book</h1>

<form action="{{ route('books.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title"
            value="{{ old('title') }}" required>

        @error('title')
            <p class="alert-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="author">Author</label>
        <input type="text" id="author" name="author"
            value="{{ old('author') }}" required>

        @error('author')
            <p class="alert-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn"
            value="{{ old('isbn') }}" required>

        @error('isbn')
            <p class="alert-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="category">Category</label>
        <input type="text" id="category" name="category"
            value="{{ old('category') }}" required>

        @error('category')
            <p class="alert-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="copies_available">Copies Available</label>
        <input type="number" id="copies_available"
            name="copies_available" min="0"
            value="{{ old('copies_available', 1) }}" required>

        @error('copies_available')
            <p class="alert-error">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit">Save Book</button>

    <a href="{{ route('books.index') }}">Cancel</a>
</form>

@endsection
