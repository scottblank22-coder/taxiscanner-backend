<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Taxi\Enums\TaxiProvider;
use App\Domain\Taxi\Models\Provider;
use Illuminate\Database\Seeder;

class ProviderPostcodeSeeder extends Seeder
{
    /**
     * Keep all seeded firms nationwide so compare returns approx fares UK-wide.
     * Admin can later restrict coverage via postcodes/towns if needed.
     */
    public function run(): void
    {
        foreach (TaxiProvider::cases() as $providerEnum) {
            $provider = Provider::query()->where('slug', $providerEnum->value)->first();
            if (! $provider) {
                continue;
            }

            $provider->coverage_mode = Provider::COVERAGE_NATIONWIDE;
            $provider->save();
            $provider->postcodes()->delete();
        }
    }
}
