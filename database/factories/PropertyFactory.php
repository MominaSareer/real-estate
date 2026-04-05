<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Apartment', 'House', 'Villa', 'Condo', 'Office'];
        
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(3, true),
            'price' => fake()->randomFloat(2, 50000, 2500000),
            'location' => fake()->city() . ', ' . fake()->stateAbbr(),
            'type' => fake()->randomElement($types),
            'image' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=800&q=80',
        ];
    }
}
