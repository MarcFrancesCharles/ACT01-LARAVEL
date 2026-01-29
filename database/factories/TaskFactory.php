<?php

namespace Database\Factories;
use App\Models\User; //IMPORTO MODEL USER
use Illuminate\Database\Eloquent\Factories\Factory;


class TaskFactory extends Factory
{
    /**
     * Factory per generar tasques fictícies
     * Defineix els atributs per defecte d'una nova tasca
     */
    public function definition(): array
    {
        return [
            // Genera un títol aleatori d'aproximadament 2 paraules usant Faker
            'title' => fake()->sentence(2),

            // Genera una descripció aleatori de 2 paràgrafs
            'description' => fake()->paragraph(2),

            // Genera un valor booleà aleatori (true o false)
            // Indica si la tasca està completada o pendent
            'completed' => fake()->boolean(),

            // Crea un usuari automàticament si no li passem un
            // Utilitza la UserFactory per generar un usuari associat
            'user_id' => User::factory(),
        ];
    }
}
