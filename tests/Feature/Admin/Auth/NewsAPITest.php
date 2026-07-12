<?php

namespace Tests\Feature\Admin\Auth;

use App\Models\News;
use App\Models\User;
use Tests\TestCase;
use Tests\CleanUpTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class NewsAPITest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    public function setUp(): void
    {
        error_reporting(E_ALL);
        parent::setUp();
    }

    /**
     * /api/news/lasted
     * Cannot call without auth
     */
    public function test_can_call_without_auth_news_lasted(): void
    {
        $response = $this->getJson('api/news/lasted');

        $response->assertStatus(401)
            ->assertJsonStructure([
                "message"
            ]);
    }

    /**
     * /api/news/lasted
     * Can call
     */
    public function test_can_call_faq_get_list(): void
    {
        $this->actingAsAuth();

        $response = $this->getJson('api/news/lasted');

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
     * /api/news/list?page=1
     * Cannot call without auth
     */
    public function test_can_call_without_auth_news_listed_page(): void
    {
        $response = $this->getJson('api/news/list?page=1');

        $response->assertStatus(401)
            ->assertJsonStructure([
                "message"
            ]);
    }

    /**
     * /api/news/list?page=1
     * Can call
     */
    public function test_can_call_news_list_page(): void
    {
        $this->actingAsAuth();

        $response = $this->getJson('api/news/list?page=1');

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
     * /api/news/09d33818-07a4-4de3-bf37-630a5c33a2ad
     * Cannot call without auth
     */
    public function test_can_call_without_auth_news_detail(): void
    {
        $response = $this->getJson('api/news/09d33818-07a4-4de3-bf37-630a5c33a2ad');

        $response->assertStatus(401)
            ->assertJsonStructure([
                "message"
            ]);
    }

    /**
     * /api/news/09d33818-07a4-4de3-bf37-630a5c33a2ad
     * Can call
     */
    public function test_can_call_news_detail(): void
    {
        $this->actingAsAuth();

        $news = News::factory()->create();

        $response = $this->getJson("api/news/$news->id");

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message",
                "data" => [
                    "id",
                    "news_category_id",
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
            ]);
    }
}
