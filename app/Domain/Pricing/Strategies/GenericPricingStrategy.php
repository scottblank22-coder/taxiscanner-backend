<?php

declare(strict_types=1);

namespace App\Domain\Pricing\Strategies;

use App\Domain\Pricing\DTOs\PricingBreakdown;
use App\Domain\Pricing\DTOs\PricingCalculationInput;
use App\Domain\Taxi\DTOs\PriceRange;
use App\Domain\Taxi\Enums\TaxiProvider;

/**
 * Shared UK-benchmark pricing strategy for newly added firms.
 * Rates come from provider_pricing_configs; formula matches AbstractPricingStrategy.
 */
class GenericPricingStrategy extends AbstractPricingStrategy
{
    public function __construct(
        private readonly TaxiProvider $provider,
    ) {}

    public function supports(TaxiProvider $provider): bool
    {
        return $provider === $this->provider;
    }

    public function calculate(PricingCalculationInput $input): PriceRange
    {
        return parent::calculate($input);
    }

    public function calculateBreakdown(PricingCalculationInput $input): PricingBreakdown
    {
        return parent::calculateBreakdown($input);
    }
}
