<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'isbn' => $this->generateIsbn13(),
            'title' => fake()->words(3, true),
            'author' => fake()->words(3, true),
            'price' => fake()->randomFloat(2,10, 100),
            'tax' => ('21'),
            'stock' => fake()->numberBetween(20,100),
            'image' => fake()->numberBetween(1,7),
            'resume' => fake()->words(15, true),
        ];
    }

    private function generateIsbn13(): string
    {
        $isbn = fake()->randomElement(['978', '979']);

        for ($i = 0; $i < 9; $i++) {
            $isbn .= fake()->numberBetween(0, 9);
        }

        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int)$isbn[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }

        $checkDigit = (10 - ($sum % 10)) % 10;

        return $isbn . $checkDigit;
    }
}
