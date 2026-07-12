<?php

namespace Tests\Feature\Admin\Auth;

use App\Models\Faq;
use App\Models\User;
use Tests\TestCase;
use Tests\CleanUpTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class FaqAPITest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    public function setUp(): void
    {
        error_reporting(E_ALL);
        parent::setUp();
    }

    /**
     * /api/faqs/list?page=1
     * Cannot call without auth
     */
    public function test_can_call_without_auth_faq_get_list(): void
    {
        $response = $this->getJson('api/faqs/list?page=1');

        $response->assertStatus(401)
            ->assertJsonStructure([
                "message"
            ]);
    }

    /**
     * /api/faqs/list?page=1
     * Can call
     */
    public function test_can_call_faq_get_list(): void
    {
        $this->actingAsAuth();

        $response = $this->getJson('api/faqs/list?page=1');

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message",
                "data" => [
                    "*" => [
                        "id",
                        "title",
                        "cover_img_src",
                        "faq_category_id",
                        "category" => [
                            "id",
                            "name",
                            "cover_img_src"
                        ]
                    ]
                ]
            ]);
    }

    /**
     * /api/faqs/lasted
     * Cannot call without auth
     */
    public function test_can_call_without_auth_faq_lasted(): void
    {
        $response = $this->getJson('api/faqs/lasted');

        $response->assertStatus(401)
            ->assertJsonStructure([
                "message"
            ]);
    }

    /**
     * /api/faqs/lasted
     * Can call
     */
    public function test_can_call_faq_lasted(): void
    {
        $this->actingAsAuth();

        $response = $this->getJson('api/faqs/lasted');

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message",
                "data" => [
                    "*" => [
                        "id",
                        "title",
                        "cover_img_src",
                        "faq_category_id",
                        "category" => [
                            "id",
                            "name",
                            "cover_img_src"
                        ]
                    ]
                ]
            ]);
    }

    /**
     * /api/faqs/09d33818-07a4-4de3-bf37-630a5c33a2ad
     * Cannot call without auth
     */
    public function test_can_call_without_auth_faq_detail(): void
    {
        $response = $this->getJson('api/faqs/09d33818-07a4-4de3-bf37-630a5c33a2ad');

        $response->assertStatus(401)
            ->assertJsonStructure([
                "message"
            ]);
    }

    /**
     * /api/faqs/09d33818-07a4-4de3-bf37-630a5c33a2ad
     * Can call
     */
    public function test_can_call_faq_detail(): void
    {
        $this->actingAsAuth();

        $faq = Faq::factory()->create();

        $response = $this->getJson("api/faqs/$faq->id");

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message",
                "data" => [
                    "faq" => [
                        "id",
                        "faq_category_id",
                        "title",
                        "description",
                        "cover_img_src",
                        "published_at",
                        "model_status",
                        "deleted_at",
                        "created_at",
                        "updated_at",
                        "category" => [
                            "id",
                            "name",
                            "cover_img_src",
                            "model_status",
                            "deleted_at",
                            "created_at",
                            "updated_at"
                        ]
                    ],
                    "relative" => [
                        '*' => [
                            "id",
                            "faq_category_id",
                            "title",
                            "description",
                            "cover_img_src",
                            "published_at",
                            "model_status",
                            "deleted_at",
                            "created_at",
                            "updated_at",
                            "category" => [
                                "id",
                                "name",
                                "cover_img_src",
                                "model_status",
                                "deleted_at",
                                "created_at",
                                "updated_at"
                            ]
                        ]
                    ]
                ]
            ]);
    }
}
