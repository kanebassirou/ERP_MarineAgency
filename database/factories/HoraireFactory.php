<?php

namespace Database\Factories;

use App\Models\Horaire;
use App\Models\Navire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Horaire>
 */
class HoraireFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Horaire::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $operationTypes = ['arrivee', 'depart', 'chargement', 'dechargement', 'maintenance', 'douane', 'pilotage'];
        $statuses = ['planned', 'in_progress', 'completed', 'cancelled'];
        
        $selectedType = $this->faker->randomElement($operationTypes);
        
        // Generate contextual descriptions based on operation type
        $descriptions = [
            'arrivee' => [
                'Arrivée prévue au port de Dakar',
                'Entrée dans le port avec pilote maritime',
                'Accostage au quai n°' . $this->faker->numberBetween(1, 15),
                'Arrivée après traversée de ' . $this->faker->numberBetween(2, 30) . ' jours',
            ],
            'depart' => [
                'Départ prévu vers ' . $this->faker->randomElement(['Nouakchott', 'Casablanca', 'Abidjan', 'Conakry']),
                'Sortie du port avec pilote maritime',
                'Appareillage après completion des formalités',
                'Départ vers destination finale',
            ],
            'chargement' => [
                'Chargement de containers sur le pont principal',
                'Chargement de ' . $this->faker->numberBetween(100, 2000) . ' tonnes de marchandises',
                'Chargement de produits pétroliers',
                'Embarquement de véhicules et équipements',
            ],
            'dechargement' => [
                'Déchargement de la cargaison en cale',
                'Déchargement de ' . $this->faker->numberBetween(50, 1500) . ' tonnes',
                'Débarquement de containers frigorifiques',
                'Vidange des citernes de produits chimiques',
            ],
            'maintenance' => [
                'Maintenance préventive des moteurs principaux',
                'Révision du système de navigation',
                'Entretien de l\'hélice et safran',
                'Contrôle des équipements de sécurité',
            ],
            'douane' => [
                'Visite douanière des marchandises',
                'Contrôle des documents de bord',
                'Inspection des soutes et cargaison',
                'Formalités douanières de sortie',
            ],
            'pilotage' => [
                'Prise de pilote à l\'entrée du port',
                'Escorte par pilote maritime',
                'Pilotage pour manœuvres d\'accostage',
                'Largage du pilote en rade',
            ],
        ];

        return [
            'navire_id' => Navire::factory(),
            'date' => $this->faker->dateTimeBetween('-30 days', '+60 days')->format('Y-m-d'),
            'time' => $this->faker->time('H:i'),
            'type' => $selectedType,
            'description' => $this->faker->randomElement($descriptions[$selectedType]),
            'location' => $this->faker->randomElement([
                'Quai n°' . $this->faker->numberBetween(1, 15),
                'Port autonome de Dakar',
                'Terminal à containers',
                'Zone d\'ancrage',
                'Bassin de radoub',
                'Terminal pétrolier',
                'Quai de pêche',
                null // Sometimes no specific location
            ]),
            'remarks' => $this->faker->optional(0.3)->paragraph(2), // 30% chance of having remarks
            'status' => $this->faker->randomElement($statuses),
            'estimated_duration' => $this->faker->optional(0.7)->randomFloat(2, 0.5, 12.0), // 70% chance of having duration
        ];
    }

    /**
     * Generate a schedule for arrival operations.
     *
     * @return Factory
     */
    public function arrival(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'arrivee',
                'description' => 'Arrivée prévue au port de Dakar - Quai n°' . $this->faker->numberBetween(1, 15),
                'time' => $this->faker->time('H:i', '12:00'),
                'estimated_duration' => $this->faker->randomFloat(2, 1.0, 3.0),
            ];
        });
    }

    /**
     * Generate a schedule for departure operations.
     *
     * @return Factory
     */
    public function departure(): Factory
    {
        return $this->state(function (array $attributes) {
            $destinations = ['Nouakchott', 'Casablanca', 'Abidjan', 'Conakry', 'Las Palmas'];
            
            return [
                'type' => 'depart',
                'description' => 'Départ vers ' . $this->faker->randomElement($destinations),
                'time' => $this->faker->time('H:i', '18:00'),
                'estimated_duration' => $this->faker->randomFloat(2, 1.0, 4.0),
            ];
        });
    }

    /**
     * Generate a schedule for loading operations.
     *
     * @return Factory
     */
    public function loading(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'chargement',
                'description' => 'Chargement de ' . $this->faker->numberBetween(100, 2000) . ' tonnes de marchandises diverses',
                'time' => $this->faker->time('H:i', '14:00'),
                'estimated_duration' => $this->faker->randomFloat(2, 2.0, 8.0),
                'location' => 'Terminal à containers',
            ];
        });
    }

    /**
     * Generate a schedule for unloading operations.
     *
     * @return Factory
     */
    public function unloading(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'dechargement',
                'description' => 'Déchargement de ' . $this->faker->numberBetween(50, 1500) . ' tonnes de cargaison',
                'time' => $this->faker->time('H:i', '10:00'),
                'estimated_duration' => $this->faker->randomFloat(2, 3.0, 10.0),
                'location' => 'Quai n°' . $this->faker->numberBetween(5, 12),
            ];
        });
    }

    /**
     * Generate a completed schedule.
     *
     * @return Factory
     */
    public function completed(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'completed',
                'date' => $this->faker->dateTimeBetween('-15 days', '-1 day')->format('Y-m-d'),
                'remarks' => 'Opération terminée avec succès.',
            ];
        });
    }

    /**
     * Generate a planned schedule for future dates.
     *
     * @return Factory
     */
    public function planned(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'planned',
                'date' => $this->faker->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            ];
        });
    }

    /**
     * Generate a schedule with a specific navire.
     *
     * @param int $navireId
     * @return Factory
     */
    public function forNavire(int $navireId): Factory
    {
        return $this->state(function (array $attributes) use ($navireId) {
            return [
                'navire_id' => $navireId,
            ];
        });
    }
}
