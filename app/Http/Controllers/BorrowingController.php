<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Borrowing::with('book')->latest();

        if ($status === 'not_returned') {
            $query->whereNull('returned_at');
        } elseif ($status === 'returned') {
            $query->whereNotNull('returned_at');
        } elseif ($status === 'overdue') {
            $query->whereNull('returned_at')
                ->whereDate('due_date', '<', today());
        }

        $borrowings = $query->get();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function create()
    {
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrower_id_number' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date', 'after:today'],
        ], [
            'due_date.after' => 'The due date must be after today.',
        ]);

        DB::transaction(function () use ($validated) {

            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available <= 0) {
                throw ValidationException::withMessages([
                    'book_id' => 'This book cannot be borrowed because no copies are available.',
                ]);
            }

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_id_number' => $validated['borrower_id_number'],
                'borrowed_at' => today()->toDateString(),
                'due_date' => $validated['due_date'],
            ]);

            $book->decrement('copies_available');
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {

            $borrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->returned_at !== null) {
                throw ValidationException::withMessages([
                    'return' => 'This book has already been returned.',
                ]);
            }

            $book = Book::whereKey($borrowing->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $borrowing->update([
                'returned_at' => today()->toDateString(),
            ]);

            $book->increment('copies_available');
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book returned successfully!');
    }
}
