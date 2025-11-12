<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Renter;
use App\Models\Property;
use App\Models\Room;

class RoomFactory extends Factory
{
    protected $model = Room::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Generates an array of fake image URLs to be stored as JSON
        $fakeImages = $this->faker->randomElements([
            'https://placehold.co/600x400/000000/FFFFFF/png?text=Room+View+1',
            'https://placehold.co/600x400/333333/FFFFFF/png?text=Room+View+2',
            'https://placehold.co/600x400/666666/FFFFFF/png?text=Bathroom',
            'https://placehold.co/600x400/999999/FFFFFF/png?text=Kitchenette',
        ], $this->faker->numberBetween(1, 4));

        return [
            // $table->string('room_number', 10);
            'room_number' => $this->faker->unique()->bothify('R-##??'),

            // $table->integer('capacity');
            'capacity' => $this->faker->numberBetween(1, 5),

            // $table->decimal('price', 10, 2);
            'price' => $this->faker->randomFloat(2, 500, 3000),

            // $table->foreignId('renter_id')->nullable();
            // By default, we set it to null. You should bind a Renter::factory() when seeding.
            'renter_id' => null,

            // $table->json('images')->nullable();
            'images' => $fakeImages,

            // $table->foreignId('property_id')->nullable();
            // By default, we set it to null. You should bind a Property::factory() when seeding.
            'property_id' => null,

            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }

    /**
     * Define a state where the room is assigned to a Renter and a Property.
     */
    public function assigned(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'renter_id' => Renter::factory(),
            'property_id' => Property::factory(),
        ]);
    }
}
