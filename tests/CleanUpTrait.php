<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Support\Facades\Facade;
use Mockery;

trait CleanUpTrait
{
    protected function tearDown(): void
    {
        parent::tearDown(); // Ensure Laravel's clean-up runs
        Mockery::close();
        Facade::clearResolvedInstances();
    }
}
