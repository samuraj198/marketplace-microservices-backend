<?php

namespace Database\Factories;

use App\Models\Attribute;
use Illuminate\Database\Eloquent\Factories\Factory;
use function Laravel\Prompts\select;

/**
 * @extends Factory<Attribute>
 */
class AttributeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $data_type = fake()->randomElement(["string", "integer", "select", "float", "boolean"]);

        return [
            'name' => fake()->name(),
            'slug' => fake()->unique()->slug(),
        ];
    }
}
