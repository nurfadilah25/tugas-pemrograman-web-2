<?php

namespace Database\Factories;

use App\Models\Strap;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Strap>
 */
class StrapFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'name' => fake()->randomElement(['Classic', 'Sport', 'Nato', 'Milanese', 'Racing']).' '.fake()->numerify('##'),
            'material' => fake()->randomElement(['Kulit', 'Silikon', 'Stainless Steel', 'Nylon', 'Karet']),
            'color' => fake()->randomElement(['Hitam', 'Coklat', 'Silver', 'Biru', 'Hijau', 'Merah']),
            'width' => fake()->randomElement([18, 20, 22, 24]),
            'price' => fake()->numberBetween(2, 30) * 10000,
            'stock' => fake()->numberBetween(0, 100),
            'description' => fake()->paragraph(),
        ];
    }
}
