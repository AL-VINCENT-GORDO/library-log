
@extends('layouts.app')

@section('title', 'Books List')

@section('content')

<h1>Books List</h1>

<p>
    <a href="{{ route('books.create') }}">+ Add New Book</a>
</p>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Category</th>
            <th>Copies Available</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->isbn }}</td>
                <td>{{ $book->category }}</td>
                <td>{{ $book->copies_available }}</td>

                <td>
                    <a href="{{ route('books.show', $book) }}">
                        View
                    </a>

                    |

                    <a href="{{ route('books.edit', $book) }}">
                        Edit
                    </a>

                    |

                    <form
                        action="{{ route('books.destroy', $book) }}"
                        method="POST"
                        style="display:inline;"
                        onsubmit="return confirm('Are you sure you want to delete this book?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No books found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
