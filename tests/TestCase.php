<?php

namespace Tests;

use App\Enums\TokenAbility;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Sanctum\Sanctum;

abstract class TestCase extends BaseTestCase
{
    public function actingAsAuth(Model $user = null)
    {
        Sanctum::actingAs($user ?? User::factory()->create(), [TokenAbility::ACCESS_API->value]);
    }
}
