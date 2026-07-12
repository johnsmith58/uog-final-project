<?php

namespace Tests\Feature\Admin\Auth;

use App\Models\User;
use Tests\TestCase;
use Tests\CleanUpTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class OnBoardingAPITest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    public function setUp(): void
    {
        error_reporting(E_ALL);
        parent::setUp();
    }

    /**
     * /api/on-boardings
     * Can call without auth
     */
    public function test_can_call_without_auth_onboarding(): void
    {
        $response = $this->getJson('api/on-boardings');

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message",
                "data" => [
                    "*" => [
                        "id",
                        "title",
                        "desc",
                        "img_src"
                    ]
                ]
            ]);
    }
}
