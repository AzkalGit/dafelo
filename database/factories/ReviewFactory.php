<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'variant_id' => Variant::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => 'Ulasan contoh untuk pengujian.',
            'status' => Review::STATUS_TAMPIL,
        ];
    }
}
