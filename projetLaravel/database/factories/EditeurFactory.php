<?php

namespace Database\Factories;

use App\Models\Editeur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Editeur>
 */
class EditeurFactory extends Factory
{
    protected $model = Editeur::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->unique()->company(),
            'ville' => $this->faker->city(),
            'pays' => $this->faker->country(),
            'site_web' => $this->faker->url(),
            'description' => $this->faker->sentence(),
        ];
    }
}
