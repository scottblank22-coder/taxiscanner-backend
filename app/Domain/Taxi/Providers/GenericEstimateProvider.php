<?php

declare(strict_types=1);

namespace App\Domain\Taxi\Providers;

use App\Domain\Taxi\Contracts\EstimateEngineInterface;
use App\Domain\Taxi\Enums\TaxiProvider;

/**
 * Shared estimate provider for firms that use DB-driven benchmark pricing
 * without a dedicated authorized API client yet.
 */
class GenericEstimateProvider extends AbstractTaxiProvider
{
    public function __construct(
        EstimateEngineInterface $estimateEngine,
        private readonly TaxiProvider $provider,
    ) {
        parent::__construct($estimateEngine);
    }

    public function getProvider(): TaxiProvider
    {
        return $this->provider;
    }
}
