<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::all();

        for ($i = 0; $i < 4; $i++) {
            Borrowing::factory()
                ->returned()
                ->for($books[$i])
                ->create();
        }

        for ($i = 4; $i < 7; $i++) {
            Borrowing::factory()
                ->overdue()
                ->for($books[$i])
                ->create();

            $books[$i]->decrement('copies_available');
        }

        for ($i = 7; $i < 10; $i++) {
            Borrowing::factory()
                ->borrowed()
                ->for($books[$i])
                ->create();

            $books[$i]->decrement('copies_available');
        }
    }
}
