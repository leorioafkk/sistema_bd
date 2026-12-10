<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $loanDate = today()->subDays(fake()->numberBetween(0, 10));

        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'pickup_location' => fake()->randomElement([
                'Mostrador de la biblioteca',
                'Sala de lectura — Piso 2',
                'Casillero de retiro rápido',
            ]),
            'loan_date' => $loanDate->toDateString(),
            'due_date' => $loanDate->copy()->addDays(14)->toDateString(),
            'return_date' => null,
            'status' => 'active',
        ];
    }

    public function returned(): static
    {
        $loanDate = today()->subDays(20);

        return $this->state(fn (array $attributes) => [
            'loan_date' => $loanDate->toDateString(),
            'due_date' => $loanDate->copy()->addDays(14)->toDateString(),
            'return_date' => today()->subDays(4)->toDateString(),
            'status' => 'returned',
        ]);
    }
}
