<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $french = fake('fr_FR');
        $sexe = $this->faker->randomElement(['M', 'F']);

        $prenoms = $sexe === 'M'
            ? ['Lucas', 'Hugo', 'Nathan', 'Louis', 'Gabriel', 'Arthur', 'Jules', 'Adam', 'Raphaël', 'Paul', 'Antoine', 'Thomas']
            : ['Emma', 'Louise', 'Jade', 'Alice', 'Chloé', 'Léa', 'Manon', 'Camille', 'Sarah', 'Inès', 'Julie', 'Sophie'];

        return [
            'matricule' => strtoupper($this->faker->unique()->bothify('ETU-2026-####')),
            'nom' => mb_strtoupper($french->lastName()),
            'prenom' => $this->faker->randomElement($prenoms),
            'date_naissance' => $french->dateTimeBetween('-27 years', '-18 years')->format('Y-m-d'),
            'sexe' => $sexe,
            'email' => $this->faker->unique()->safeEmail(),
            'telephone' => $french->numerify('06 ## ## ## ##'),
            'adresse' => $french->streetAddress().', '.$french->city(),
            'filiere' => $this->faker->randomElement([
                'Informatique',
                'Gestion',
                'Droit',
                'Médecine',
                'Génie Civil',
                'Comptabilité',
                'Marketing',
                'Réseaux & Télécoms',
            ]),
            'date_inscription' => $french->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
        ];
    }
}
