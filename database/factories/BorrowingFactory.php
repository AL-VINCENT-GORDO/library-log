<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->numerify('2026-#####'),
            'borrowed_at' => fake()->dateTimeBetween('-30 days', '-10 days')->format('Y-m-d'),
            'due_date' => fake()->dateTimeBetween('+1 day', '+14 days')->format('Y-m-d'),
            'returned_at' => null,
        ];
    }

    public function returned(): static
    {
        return $this->state(fn (array $attributes) => [
            'returned_at' => fake()->dateTimeBetween('-9 days', '-1 day')->format('Y-m-d'),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'borrowed_at' => fake()->dateTimeBetween('-30 days', '-10 days')->format('Y-m-d'),
            'due_date' => fake()->dateTimeBetween('-9 days', '-1 day')->format('Y-m-d'),
            'returned_at' => null,
        ]);
    }

    public function borrowed(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => fake()->dateTimeBetween('+1 day', '+14 days')->format('Y-m-d'),
            'returned_at' => null,
        ]);
    }
}
