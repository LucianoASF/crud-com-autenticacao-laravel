<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'descricao' => $this->faker->paragraph(1),
            'valor' => $this->faker->randomFloat(2, 10, 1000),
            'marca' => $this->faker->company(),
            'nome' => $this->faker->word()
        ];
    }
}
