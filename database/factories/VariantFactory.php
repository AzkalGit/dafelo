<?php

namespace Database\Factories;

use App\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Variant>
 */
class VariantFactory extends Factory
{
    public function definition(): array
    {
        $nama = fake()->unique()->words(2, true);

        return [
            'name' => $nama,
            'slug' => Str::slug($nama),
            'description' => 'Deskripsi contoh.',
            'price_s' => 8000,
            'price_m' => 12000,
            'price_l' => 16000,
            'status' => Variant::STATUS_AKTIF,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Variant::STATUS_NONAKTIF,
        ]);
    }
}
