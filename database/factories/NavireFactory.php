<?php

namespace Database\Factories;

use App\Models\Navire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Navire>
 */
class NavireFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Navire::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $shipTypes = Navire::getShipTypes();
        $flags = Navire::getFlags();
        
        $shipNames = [
            'Atlantic Explorer',
            'Sahel Maritime',
            'Ocean Pioneer',
            'West African Star',
            'Maritime Express',
            'Coastal Navigator',
            'Trade Winds',
            'Sunset Cargo',
            'Blue Horizon',
            'Golden Wave',
            'Sea Breeze',
            'African Pride',
            'Desert Ocean',
            'Tropical Merchant',
            'Continental Trader',
        ];

        $captainNames = [
            'Capitaine Diallo',
            'Capitaine Ould Sid',
            'Capitaine Traoré',
            'Capitaine Camara',
            'Capitaine Koné',
            'Capitaine Touré',
            'Capitaine Sow',
            'Capitaine Ba',
            'Capitaine Cissé',
            'Capitaine Dembélé',
        ];

        $ports = [
            'Dakar',
            'Nouakchott',
            'Abidjan',
            'Conakry',
            'Banjul',
            'Bissau',
            'Praia',
            'Freetown',
            'Monrovia',
            'Accra',
        ];

        return [
            // Informations Générales
            'nom' => $this->faker->unique()->randomElement($shipNames),
            'type' => $this->faker->randomElement($shipTypes),
            'port_immatriculation' => $this->faker->randomElement($ports),
            'pavillon' => $this->faker->randomElement($flags),

            // Identification Technique
            'indicatif_appel' => strtoupper($this->faker->bothify('???###')),
            'numero_omi' => $this->faker->unique()->numerify('#######'),
            'mmsi' => $this->faker->unique()->numerify('#########'),
            'numero_officiel' => strtoupper($this->faker->bothify('??-####-###')),
            'loa' => $this->faker->randomFloat(1, 50, 300),

            // Informations du Capitaine
            'nom_capitaine' => $this->faker->randomElement($captainNames),
            'email_capitaine' => $this->faker->safeEmail(),
            'telephone_capitaine' => $this->generateWestAfricanPhone(),

            // Carburants et Fluides (en tonnes)
            'soutes' => $this->faker->randomFloat(1, 100, 800),
            'fo' => $this->faker->randomFloat(1, 50, 600),
            'do' => $this->faker->randomFloat(1, 20, 100),
            'fw' => $this->faker->randomFloat(1, 30, 150),

            // Navigation et Cargaison
            'drafts_av' => $this->faker->randomFloat(1, 3, 15),
            'drafts_aft' => $this->faker->randomFloat(1, 3, 15),
            'cargaison_totale' => $this->faker->randomFloat(1, 500, 8000),
            'cargaison_decharger' => $this->faker->randomFloat(1, 300, 6000),
        ];
    }

    /**
     * Generate a West African phone number.
     *
     * @return string
     */
    private function generateWestAfricanPhone(): string
    {
        $countryCodes = [
            '+221', // Sénégal
            '+222', // Mauritanie
            '+223', // Mali
            '+224', // Guinée
            '+225', // Côte d'Ivoire
            '+233', // Ghana
            '+226', // Burkina Faso
            '+227', // Niger
        ];

        $countryCode = $this->faker->randomElement($countryCodes);
        $number = $this->faker->numerify('## ### ## ##');
        
        return "{$countryCode} {$number}";
    }

    /**
     * Create a cargo ship.
     *
     * @return static
     */
    public function cargo(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'Cargo',
                'loa' => $this->faker->randomFloat(1, 80, 200),
                'cargaison_totale' => $this->faker->randomFloat(1, 1000, 5000),
                'cargaison_decharger' => $this->faker->randomFloat(1, 800, 4000),
            ];
        });
    }

    /**
     * Create a tanker ship.
     *
     * @return static
     */
    public function tanker(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'Pétrolier',
                'loa' => $this->faker->randomFloat(1, 120, 300),
                'soutes' => $this->faker->randomFloat(1, 300, 800),
                'fo' => $this->faker->randomFloat(1, 200, 600),
                'cargaison_totale' => $this->faker->randomFloat(1, 2000, 8000),
            ];
        });
    }

    /**
     * Create a container ship.
     *
     * @return static
     */
    public function container(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'Porte-conteneurs',
                'loa' => $this->faker->randomFloat(1, 150, 280),
                'cargaison_totale' => $this->faker->randomFloat(1, 1500, 6000),
                'cargaison_decharger' => $this->faker->randomFloat(1, 1200, 5000),
            ];
        });
    }

    /**
     * Create a bulk carrier ship.
     *
     * @return static
     */
    public function bulkCarrier(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'Vraquier',
                'loa' => $this->faker->randomFloat(1, 100, 250),
                'cargaison_totale' => $this->faker->randomFloat(1, 2000, 7000),
                'cargaison_decharger' => $this->faker->randomFloat(1, 1800, 6500),
            ];
        });
    }

    /**
     * Create a ship with Senegalese flag.
     *
     * @return static
     */
    public function senegalese(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'pavillon' => 'Sénégal',
                'port_immatriculation' => 'Dakar',
                'telephone_capitaine' => '+221 ' . $this->faker->numerify('## ### ## ##'),
            ];
        });
    }

    /**
     * Create a ship with complete captain information.
     *
     * @return static
     */
    public function withCompleteCaptain(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'nom_capitaine' => $this->faker->randomElement([
                    'Capitaine Diallo',
                    'Capitaine Ould Sid',
                    'Capitaine Traoré',
                    'Capitaine Camara',
                ]),
                'email_capitaine' => $this->faker->safeEmail(),
                'telephone_capitaine' => $this->generateWestAfricanPhone(),
            ];
        });
    }

    /**
     * Create a ship without captain information.
     *
     * @return static
     */
    public function withoutCaptain(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'nom_capitaine' => null,
                'email_capitaine' => null,
                'telephone_capitaine' => null,
            ];
        });
    }
}
