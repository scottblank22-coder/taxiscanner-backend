<?php

declare(strict_types=1);

namespace App\Domain\Taxi\Enums;

enum TaxiProvider: string
{
    case UBER = 'uber';
    case BOLT = 'bolt';
    case STREETCARS = 'streetcars';
    case VEEZU = 'veezu';

    case ADDISON_LEE = 'addison-lee';
    case TAKE_ME = 'take-me';
    case DG = 'dg';
    case NEARBY = 'nearby';
    case GLASGO = 'glasgo';
    case SKYLINE = 'skyline';
    case ALPHA = 'alpha';
    case DELTA = 'delta';
    case FONACAB = 'fonacab';
    case GETT = 'gett';
    case FREE_NOW = 'free-now';
    case MINICABIT = 'minicabit';
    case HUDDERSFIELD_TAXIS = 'huddersfield-taxis';
    case STAR_CARS = 'star-cars';
    case TAXISE_001 = '001';
    case BORO = 'boro';

    public function displayName(): string
    {
        return match ($this) {
            self::UBER => 'Uber',
            self::BOLT => 'Bolt',
            self::STREETCARS => 'StreetCars',
            self::VEEZU => 'Veezu',
            self::ADDISON_LEE => 'Addison Lee',
            self::TAKE_ME => 'Take Me',
            self::DG => 'DG',
            self::NEARBY => 'Near By',
            self::GLASGO => 'Glasgo',
            self::SKYLINE => 'Sky Line',
            self::ALPHA => 'Alpha',
            self::DELTA => 'Delta',
            self::FONACAB => 'Fonacab',
            self::GETT => 'Gett',
            self::FREE_NOW => 'Free Now',
            self::MINICABIT => 'Minicabit',
            self::HUDDERSFIELD_TAXIS => 'Huddersfield taxis',
            self::STAR_CARS => 'Star cars',
            self::TAXISE_001 => '001',
            self::BORO => 'Boro',
        };
    }

    public function defaultBookingUrl(): string
    {
        return match ($this) {
            self::UBER => 'https://m.uber.com/ul/?action=setPickup',
            self::BOLT => 'https://bolt.eu',
            self::STREETCARS => 'https://www.streetcarsmanchester.co.uk',
            self::VEEZU => 'https://www.veezu.co.uk',
            self::ADDISON_LEE => 'https://www.addisonlee.com',
            self::TAKE_ME => 'https://takeme.taxi',
            self::DG => 'https://dgcars.co.uk',
            self::NEARBY => 'https://nearbygroup.co.uk/newcastle/',
            self::GLASGO => 'https://glasgocabs.co.uk',
            self::SKYLINE => 'https://www.skylinetaxis.co.uk',
            self::ALPHA => 'https://www.alphataxis.co.uk',
            self::DELTA => 'https://www.deltataxis.net',
            self::FONACAB => 'https://www.fonacab.com',
            self::GETT => 'https://www.gett.com/uk',
            self::FREE_NOW => 'https://www.free-now.com/uk/ride/taxi-london/',
            self::MINICABIT => 'https://www.minicabit.com/taxi-booking-app',
            self::HUDDERSFIELD_TAXIS => 'https://huddersfieldtaxisltd.com',
            self::STAR_CARS => 'https://www.starcarsbirmingham.com',
            self::TAXISE_001 => 'https://www.001taxis.com',
            self::BORO => 'https://www.borotaxis.co.uk',
        };
    }

    /**
     * Providers that use the shared estimate + abstract pricing pipeline
     * (no provider-specific strategy subclass).
     *
     * @return list<self>
     */
    public static function genericEstimateProviders(): array
    {
        return array_values(array_filter(
            self::cases(),
            static fn (self $provider) => $provider->usesGenericEstimatePipeline(),
        ));
    }

    public function usesGenericEstimatePipeline(): bool
    {
        return match ($this) {
            self::UBER, self::BOLT, self::STREETCARS, self::VEEZU => false,
            default => true,
        };
    }

    /**
     * Typical UK city-centre wait estimate (minutes).
     */
    public function estimatedPickupMinutes(): int
    {
        return match ($this) {
            self::UBER => 4,
            self::BOLT => 5,
            self::STREETCARS => 7,
            self::VEEZU => 8,
            self::ADDISON_LEE => 6,
            self::TAKE_ME => 6,
            self::DG => 7,
            self::NEARBY => 7,
            self::GLASGO => 7,
            self::SKYLINE => 8,
            self::ALPHA => 7,
            self::DELTA => 7,
            self::FONACAB => 8,
            self::GETT => 5,
            self::FREE_NOW => 5,
            self::MINICABIT => 6,
            self::HUDDERSFIELD_TAXIS => 8,
            self::STAR_CARS => 8,
            self::TAXISE_001 => 7,
            self::BORO => 8,
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
