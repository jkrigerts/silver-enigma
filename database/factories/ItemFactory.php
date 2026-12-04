<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'category' => fake()->randomElement(array_keys(Item::CATEGORIES)),
            'location' => fake()->randomElement(['Sporta zāle', 'Ēdnīca', 'Garderobe', 'Bibliotēka']),
            'found_on' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'image_path' => null,
        ];
    }
}
