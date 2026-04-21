<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\RealEstate;

/**
 * @extends Factory<RealEstate>
 */
class RealEstateFactory extends Factory
{
    protected $model = RealEstate::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement([
            'house',
            'department',
            'land',
            'commercial_ground'
        ]);
        
        return [
            'name' => fake()->company(),
            'real_state_type' => $type,
            'street' => fake()->streetName(),
            'external_number' => fake()->regexify('[A-Za-z0-9-]{1,12}'),
            'internal_number' =>
                in_array($type,[
                    'department',
                    'commercial_ground'
                ])
                ? fake()->bothify('A-##')
                : null,
            'neighborhood' => fake()->citySuffix(),
            'city' => fake()->city(),
            'country' => fake()->countryCode(),
            'rooms' => fake()->numberBetween(1,5),
            'bathrooms' =>
                in_array($type,[
                    'land',
                    'commercial_ground'
                ])
                ? 0
                : fake()->numberBetween(1,3),
            'comments' =>
                fake()->optional()
                    ->sentence()
        ];
    }
}
