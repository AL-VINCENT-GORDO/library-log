
@extends('layouts.app')

@section('title', 'Book Details')

@section('content')

<h1>Book Details</h1>

<div>
    <p><strong>Title:</strong> {{ $book->title }}</p>
    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
    <p><strong>Category:</strong> {{ $book->category }}</p>
    <p><strong>Copies Available:</strong> {{ $book->copies_available }}</p>
</div>

<p>
    <a href="{{ route('books.edit', $book) }}">Edit Book</a>
    |
    <a href="{{ route('books.index') }}">Back to Books</a>
</p>

<hr>

<h2>Borrowing History</h2>

<table>
    <thead>
        <tr>
            <th>Borrower</th>
            <th>ID Number</th>
            <th>Borrowed Date</th>
            <th>Due Date</th>
            <th>Returned Date</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($book->borrowings as $borrowing)

            @php
                $isOverdue = !$borrowing->returned_at
                    && $borrowing->due_date->lt(today());
            @endphp

            <tr style="{{ $isOverdue ? 'background-color: #ffcccc;' : '' }}">
                <td>{{ $borrowing->borrower_name }}</td>
                <td>{{ $borrowing->borrower_id_number }}</td>
                <td>{{ $borrowing->borrowed_at->format('Y-m-d') }}</td>
                <td>{{ $borrowing->due_date->format('Y-m-d') }}</td>

                <td>
                    {{ $borrowing->returned_at
                        ? $borrowing->returned_at->format('Y-m-d')
                        : 'Not returned' }}
                </td>

                <td>
                    @if ($borrowing->returned_at)
                        Returned
                    @elseif ($isOverdue)
                        Overdue
                    @else
                        Borrowed
                    @endif
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="6">No borrowing history for this book.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
