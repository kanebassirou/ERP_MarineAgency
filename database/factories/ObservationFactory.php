<?php

namespace Database\Factories;

use App\Models\Observation;
use App\Models\Navire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Observation>
 */
class ObservationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Observation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['observation', 'remark'];
        $type = $this->faker->randomElement($types);

        // Generate contextual titles and descriptions based on type
        if ($type === 'observation') {
            $titles = [
                'Inspection de routine',
                'Vérification des équipements',
                'Contrôle de sécurité',
                'Observation météorologique',
                'État de la cargaison',
                'Inspection des grues',
                'Contrôle du pont',
                'Vérification des amarres',
                'État des installations portuaires',
                'Observation de l\'équipage'
            ];

            $descriptions = [
                'Inspection complète des équipements de sécurité. Tous les éléments sont conformes.',
                'Vérification des systèmes de navigation et communication. Fonctionnement nominal.',
                'Contrôle visuel de la coque et des superstructures. Aucune anomalie détectée.',
                'Conditions météorologiques favorables. Mer calme, vent faible.',
                'Cargaison correctement arrimée et sécurisée selon les procédures.',
                'Grues portuaires opérationnelles. Test de fonctionnement effectué.',
                'État général du navire satisfaisant. Maintenance à jour.',
                'Amarrage sécurisé. Défenses en bon état.',
                'Installations portuaires en bon état. Accès dégagé.',
                'Équipage au complet. Briefing sécurité effectué.'
            ];
        } else {
            $titles = [
                'Grue N°2 indisponible',
                'Retard dans les opérations',
                'Problème électrique',
                'Fuite hydraulique détectée',
                'Personnel insuffisant',
                'Conditions météo défavorables',
                'Panne de communication',
                'Défaut d\'éclairage',
                'Problème de carburant',
                'Incident mineur'
            ];

            $descriptions = [
                'Grue N°2 hors service suite à une panne hydraulique. Réparation en cours.',
                'Retard de 2 heures dans les opérations de chargement dû à un problème technique.',
                'Coupure électrique temporaire dans la zone de stockage. Alimentation de secours activée.',
                'Fuite hydraulique détectée sur le système principal. Intervention technique nécessaire.',
                'Manque de personnel qualifié pour les opérations de nuit. Renfort demandé.',
                'Vents forts et mer agitée. Suspension temporaire des opérations.',
                'Problème de communication radio avec le port. Utilisation des moyens alternatifs.',
                'Défaillance de l\'éclairage sur le quai N°3. Signalé aux services techniques.',
                'Niveau de carburant plus bas que prévu. Approvisionnement prioritaire requis.',
                'Incident mineur sans conséquence. Procédure de sécurité respectée.'
            ];
        }

        return [
            'navire_id' => Navire::factory(),
            'entry_date' => $this->faker->dateTimeBetween('-30 days', '+5 days')->format('Y-m-d'),
            'time' => $this->faker->time('H:i:s'),
            'type' => $type,
            'title' => $this->faker->randomElement($titles),
            'description' => $this->faker->randomElement($descriptions),
        ];
    }

    /**
     * Indicate that the observation is of type "observation".
     */
    public function observation(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'observation',
        ]);
    }

    /**
     * Indicate that the observation is of type "remark".
     */
    public function remark(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'remark',
        ]);
    }

    /**
     * Set a specific navire.
     */
    public function forNavire(Navire $navire): static
    {
        return $this->state(fn(array $attributes) => [
            'navire_id' => $navire->id,
        ]);
    }

    /**
     * Set a specific date.
     */
    public function onDate(string $date): static
    {
        return $this->state(fn(array $attributes) => [
            'entry_date' => $date,
        ]);
    }

    /**
     * Set morning time (06:00 - 12:00).
     */
    public function morning(): static
    {
        return $this->state(fn(array $attributes) => [
            'time' => $this->faker->time('H:i:s', '12:00:00'),
        ]);
    }

    /**
     * Set afternoon time (12:00 - 18:00).
     */
    public function afternoon(): static
    {
        return $this->state(fn(array $attributes) => [
            'time' => $this->faker->timeBetween('12:00:00', '18:00:00')->format('H:i:s'),
        ]);
    }

    /**
     * Set evening time (18:00 - 23:59).
     */
    public function evening(): static
    {
        return $this->state(fn(array $attributes) => [
            'time' => $this->faker->timeBetween('18:00:00', '23:59:59')->format('H:i:s'),
        ]);
    }
}
