<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Taxi\Enums\TaxiProvider;
use App\Domain\Taxi\Models\Provider;
use App\Domain\Taxi\Models\ProviderPricingConfig;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providersData = [
            $this->provider(TaxiProvider::UBER, 1, '/logos/uber.svg', [
                'base_fare' => 2.50,
                'per_mile_rate' => 1.40,
                'per_minute_rate' => 0.15,
                'minimum_fare' => 4.50,
                'booking_fee' => 0.50,
                'airport_fee' => 4.00,
            ]),
            $this->provider(TaxiProvider::BOLT, 2, '/logos/bolt.svg', [
                'base_fare' => 2.20,
                'per_mile_rate' => 1.35,
                'per_minute_rate' => 0.14,
                'minimum_fare' => 4.20,
                'booking_fee' => 0.40,
                'airport_fee' => 4.00,
            ]),
            $this->provider(TaxiProvider::STREETCARS, 3, '/logos/streetcars.svg', [
                'base_fare' => 3.00,
                'per_mile_rate' => 1.60,
                'per_minute_rate' => 0.10,
                'minimum_fare' => 3.50,
                'booking_fee' => 0.00,
                'airport_fee' => 3.50,
            ]),
            $this->provider(TaxiProvider::VEEZU, 4, '/logos/veezu.svg', [
                'base_fare' => 2.80,
                'per_mile_rate' => 1.50,
                'per_minute_rate' => 0.12,
                'minimum_fare' => 4.80,
                'booking_fee' => 0.00,
                'airport_fee' => 3.50,
            ]),

            // UK benchmark estimates for newly added firms (indicative, not live tariffs)
            $this->provider(TaxiProvider::ADDISON_LEE, 5, null, [
                'base_fare' => 3.50,
                'per_mile_rate' => 2.20,
                'per_minute_rate' => 0.25,
                'minimum_fare' => 8.00,
                'booking_fee' => 1.50,
                'airport_fee' => 5.00,
            ]),
            $this->provider(TaxiProvider::TAKE_ME, 6, null, [
                'base_fare' => 2.30,
                'per_mile_rate' => 1.40,
                'per_minute_rate' => 0.14,
                'minimum_fare' => 4.40,
                'booking_fee' => 0.35,
                'airport_fee' => 3.50,
            ]),
            $this->provider(TaxiProvider::DG, 7, null, [
                'base_fare' => 2.50,
                'per_mile_rate' => 1.45,
                'per_minute_rate' => 0.12,
                'minimum_fare' => 4.50,
                'booking_fee' => 0.00,
                'airport_fee' => 3.00,
            ]),
            $this->provider(TaxiProvider::NEARBY, 8, null, [
                'base_fare' => 2.60,
                'per_mile_rate' => 1.50,
                'per_minute_rate' => 0.13,
                'minimum_fare' => 4.80,
                'booking_fee' => 0.00,
                'airport_fee' => 3.00,
            ]),
            $this->provider(TaxiProvider::GLASGO, 9, null, [
                'base_fare' => 2.40,
                'per_mile_rate' => 1.35,
                'per_minute_rate' => 0.12,
                'minimum_fare' => 4.50,
                'booking_fee' => 0.00,
                'airport_fee' => 3.50,
            ]),
            $this->provider(TaxiProvider::SKYLINE, 10, null, [
                'base_fare' => 2.70,
                'per_mile_rate' => 1.55,
                'per_minute_rate' => 0.13,
                'minimum_fare' => 5.00,
                'booking_fee' => 0.00,
                'airport_fee' => 3.50,
            ]),
            $this->provider(TaxiProvider::ALPHA, 11, null, [
                'base_fare' => 2.55,
                'per_mile_rate' => 1.48,
                'per_minute_rate' => 0.12,
                'minimum_fare' => 4.70,
                'booking_fee' => 0.00,
                'airport_fee' => 3.00,
            ]),
            $this->provider(TaxiProvider::DELTA, 12, null, [
                'base_fare' => 2.65,
                'per_mile_rate' => 1.52,
                'per_minute_rate' => 0.13,
                'minimum_fare' => 4.90,
                'booking_fee' => 0.00,
                'airport_fee' => 3.50,
            ]),
            $this->provider(TaxiProvider::FONACAB, 13, null, [
                'base_fare' => 2.45,
                'per_mile_rate' => 1.42,
                'per_minute_rate' => 0.12,
                'minimum_fare' => 4.60,
                'booking_fee' => 0.00,
                'airport_fee' => 3.00,
            ]),
            $this->provider(TaxiProvider::GETT, 14, null, [
                'base_fare' => 2.60,
                'per_mile_rate' => 1.45,
                'per_minute_rate' => 0.16,
                'minimum_fare' => 5.00,
                'booking_fee' => 0.50,
                'airport_fee' => 4.00,
            ]),
            $this->provider(TaxiProvider::FREE_NOW, 15, null, [
                'base_fare' => 2.70,
                'per_mile_rate' => 1.50,
                'per_minute_rate' => 0.18,
                'minimum_fare' => 5.50,
                'booking_fee' => 0.60,
                'airport_fee' => 4.50,
            ]),
            $this->provider(TaxiProvider::MINICABIT, 16, null, [
                'base_fare' => 2.40,
                'per_mile_rate' => 1.38,
                'per_minute_rate' => 0.14,
                'minimum_fare' => 4.50,
                'booking_fee' => 0.30,
                'airport_fee' => 3.50,
            ]),
            $this->provider(TaxiProvider::HUDDERSFIELD_TAXIS, 17, null, [
                'base_fare' => 2.50,
                'per_mile_rate' => 1.40,
                'per_minute_rate' => 0.11,
                'minimum_fare' => 4.50,
                'booking_fee' => 0.00,
                'airport_fee' => 3.00,
            ]),
            $this->provider(TaxiProvider::STAR_CARS, 18, null, [
                'base_fare' => 2.55,
                'per_mile_rate' => 1.45,
                'per_minute_rate' => 0.12,
                'minimum_fare' => 4.70,
                'booking_fee' => 0.00,
                'airport_fee' => 3.50,
            ]),
            $this->provider(TaxiProvider::TAXISE_001, 19, null, [
                'base_fare' => 2.60,
                'per_mile_rate' => 1.50,
                'per_minute_rate' => 0.13,
                'minimum_fare' => 4.80,
                'booking_fee' => 0.00,
                'airport_fee' => 3.50,
            ]),
            $this->provider(TaxiProvider::BORO, 20, null, [
                'base_fare' => 2.40,
                'per_mile_rate' => 1.38,
                'per_minute_rate' => 0.11,
                'minimum_fare' => 4.40,
                'booking_fee' => 0.00,
                'airport_fee' => 3.00,
            ]),
        ];

        foreach ($providersData as $pData) {
            $pricing = $pData['pricing'];
            unset($pData['pricing']);

            /** @var Provider $provider */
            $provider = Provider::updateOrCreate(
                ['slug' => $pData['slug']],
                $pData
            );

            ProviderPricingConfig::updateOrCreate(
                ['provider_id' => $provider->id, 'is_active' => true],
                $pricing
            );
        }
    }

    /**
     * @param  array{
     *     base_fare: float,
     *     per_mile_rate: float,
     *     per_minute_rate: float,
     *     minimum_fare: float,
     *     booking_fee: float,
     *     airport_fee: float
     * }  $rates
     * @return array<string, mixed>
     */
    private function provider(TaxiProvider $provider, int $sortOrder, ?string $logoUrl, array $rates): array
    {
        return [
            'slug' => $provider->value,
            'name' => $provider->displayName(),
            'display_name' => $provider->displayName(),
            'is_active' => true,
            'coverage_mode' => Provider::COVERAGE_NATIONWIDE,
            'logo_url' => $logoUrl,
            'booking_url_template' => $provider->defaultBookingUrl(),
            'sort_order' => $sortOrder,
            'pricing' => [
                'base_fare' => $rates['base_fare'],
                'per_mile_rate' => $rates['per_mile_rate'],
                'per_minute_rate' => $rates['per_minute_rate'],
                'minimum_fare' => $rates['minimum_fare'],
                'booking_fee' => $rates['booking_fee'],
                'airport_fee' => $rates['airport_fee'],
                'dynamic_multiplier' => 1.00,
                'calibration_multiplier' => 1.0000,
                'currency' => 'GBP',
                'is_active' => true,
                'config_data' => [
                    'notes' => 'TaxiScanner estimation assumptions - not live provider pricing',
                    'estimate_low_multiplier' => 0.95,
                    'estimate_high_multiplier' => 1.05,
                ],
            ],
        ];
    }
}
