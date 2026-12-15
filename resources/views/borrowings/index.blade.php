
@extends('layouts.app')

@section('title', 'Borrowing Log')

@section('content')

<h1>Borrowing Log</h1>

<p>
    <a href="{{ route('borrowings.create') }}">+ Borrow a Book</a>
</p>

<h3>Filter Records</h3>

<p>
    <a href="{{ route('borrowings.index') }}">All</a> |
    <a href="{{ route('borrowings.index', ['status' => 'not_returned']) }}">Not Returned</a> |
    <a href="{{ route('borrowings.index', ['status' => 'returned']) }}">Returned</a> |
    <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}">Overdue</a>
</p>

<table>
    <thead>
        <tr>
            <th>Book Title</th>
            <th>Borrower</th>
            <th>ID Number</th>
            <th>Borrowed Date</th>
            <th>Due Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        @forelse ($borrowings as $borrowing)

            @php
                $isOverdue = !$borrowing->returned_at
                    && $borrowing->due_date->lt(today());
            @endphp

            <tr style="{{ $isOverdue ? 'background-color: #ffcccc; color: #7f1d1d;' : '' }}">

                <td>
                    <a href="{{ route('books.show', $borrowing->book) }}">
                        {{ $borrowing->book->title }}
                    </a>
                </td>

                <td>{{ $borrowing->borrower_name }}</td>

                <td>{{ $borrowing->borrower_id_number }}</td>

                <td>{{ $borrowing->borrowed_at->format('Y-m-d') }}</td>

                <td>{{ $borrowing->due_date->format('Y-m-d') }}</td>

                <td>
                    @if ($borrowing->returned_at)
                        Returned
                    @elseif ($isOverdue)
                        Overdue
                    @else
                        Borrowed
                    @endif
                </td>

                <td>
                    @if (!$borrowing->returned_at)

                        <form
                            action="{{ route('borrowings.return', $borrowing) }}"
                            method="POST"
                            onsubmit="return confirm('Confirm book return?')"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit">Return</button>
                        </form>

                    @else
                        Already Returned
                    @endif
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="7">No borrowing records found.</td>
            </tr>

        @endforelse

    </tbody>
</table>

@endsection
