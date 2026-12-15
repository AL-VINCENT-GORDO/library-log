@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Borrow a Book</h4>
                </div>
                <div class="card-body">
                    @if ($books->isEmpty())
                        <div class="alert alert-warning mb-0">
                            No books are currently available for borrowing.
                        </div>
                    @else
                        <form action="{{ route('borrowings.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="book_id" class="form-label">Select Book</label>
                                <select name="book_id" id="book_id" class="form-select @error('book_id') is-invalid @enderror">
                                    <option value="">-- Choose an available book --</option>
                                    @foreach ($books as $book)
                                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                            {{ $book->title }} by {{ $book->author }} ({{ $book->copies_available }} available)
                                        </option>
                                    @endforeach
                                </select>
                                @error('book_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="borrower_name" class="form-label">Borrower Name</label>
                                <input
                                    type="text"
                                    name="borrower_name"
                                    id="borrower_name"
                                    class="form-control @error('borrower_name') is-invalid @enderror"
                                    value="{{ old('borrower_name') }}"
                                    placeholder="e.g., Juan Dela Cruz"
                                >
                                @error('borrower_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="borrower_id_number" class="form-label">Student / Employee ID Number</label>
                                <input
                                    type="text"
                                    name="borrower_id_number"
                                    id="borrower_id_number"
                                    class="form-control @error('borrower_id_number') is-invalid @enderror"
                                    value="{{ old('borrower_id_number') }}"
                                    placeholder="e.g., 2026-00123"
                                >
                                @error('borrower_id_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="due_date" class="form-label">Due Date</label>
                                <input
                                    type="date"
                                    name="due_date"
                                    id="due_date"
                                    class="form-control @error('due_date') is-invalid @enderror"
                                    value="{{ old('due_date') }}"
                                >
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Confirm Borrow</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection