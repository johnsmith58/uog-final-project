<?php

namespace Tests\Feature\Admin\Auth;

use App\Models\User;
use App\Models\VerificationCode;
use Carbon\Carbon;
use Tests\TestCase;
use Tests\CleanUpTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class UserAPITest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    public function setUp(): void
    {
        error_reporting(E_ALL);
        parent::setUp();
    }

    /**
     * /api/user/profile/me
     * Cannot call without authentication
     */
    public function test_cannt_call_without_auth_profile_me(): void
    {
        $response = $this->getJson("/api/user/profile/me");

        $response->assertStatus(401)
            ->assertJsonStructure([
                "message"
            ]);
    }

    /**
     * /api/user/profile/me
     * Can call with auth
     */
    public function test_can_call_profile_me(): void
    {
        $this->actingAsAuth();

        $response = $this->getJson("/api/user/profile/me");

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message",
                "data" => [
                    "id",
                    "name",
                    "email",
                    "email_verified_at",
                    "created_at",
                    "updated_at",
                    "phone_number",
                    "dob",
                    "gender",
                    "identification_number",
                    "profile_img_src"
                ]
            ]);
    }

    /**
     * /api/user/profile/me
     * Can call with auth
     */
    public function test_can_validation_update_profile(): void
    {
        $this->actingAsAuth();

        $response = $this->postJson("/api/user/profile/me", []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "message",
                "errors" => [
                    "name",
                    "email",
                    "dob",
                    "gender"
                ]
            ]);
    }

    /**
     * /api/user/profile/me
     * Can call update profile
     */
    public function test_can_call_update_profile(): void
    {
        $user = User::factory()->create();
        $this->actingAsAuth($user);

        $data = [
            "name" => "Example User",
            "email" => $user->email,
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => $user->identification_number,
            "lang" => "zh"
        ];

        $response = $this->postJson("/api/user/profile/me", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }

    /**
     * /api/user/profile/delete
     * Can validation
     */
    public function test_can_validation_delete_user(): void
    {
        $this->actingAsAuth();

        $response = $this->deleteJson("/api/user/profile/delete", []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "message",
                "errors" => [
                    "option"
                ]
            ]);
    }

    /**
     * /api/user/profile/delete
     * Can validation if option value is other reason can't be null
     */
    public function test_can_reason_validation_when_option_is_other_delete_user(): void
    {
        $this->actingAsAuth();

        $data = [
            "option" => "OTHER"
        ];

        $response = $this->deleteJson("/api/user/profile/delete", $data);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "message",
                "errors" => [
                    "reason"
                ]
            ]);
    }

    /**
     * /api/user/profile/delete
     * Can call
     */
    public function test_can_call_delete_user(): void
    {
        $this->actingAsAuth();

        $data = [
            "option" => "OTHER",
            "reason" => "DELETE ACCOUNT"
        ];

        $response = $this->deleteJson("/api/user/profile/delete", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }

    /**
     * /api/user/verify/user-login/request
     * Can validation old password match
     */
    public function test_cannot_call_with_wrong_old_password_verify_email_phonenumber_user(): void
    {
        $user = User::factory()->create();
        $this->actingAsAuth($user);

        $data = [
            "verify_type" => "VERIFYEMAIL",
            "verify_address" => $user->email,
            "old_password" => "wrongOldPassword"
        ];

        $response = $this->postJson("/api/user/verify/user-login/request", $data);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "code",
                "message",
                "errors" => [
                    "old_password"
                ]
            ]);
    }

    /**
     * /api/user/verify/user-login/request
     * Can call
     */
    public function test_can_call_verify_email_phonenumber_user(): void
    {
        $user = User::factory()->create();
        $this->actingAsAuth($user);

        $data = [
            "verify_type" => "VERIFYEMAIL",
            "verify_address" => $user->email,
            "old_password" => "password"
        ];

        $response = $this->postJson("/api/user/verify/user-login/request", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message",
                "data" => [
                    "verify_id"
                ]
            ]);
    }

    /**
     * /api/user/verify/user-login/update
     * Cannot call user login update with unmatch request verify type
     */
    public function test_cannot_call_user_login_update_with_validated_unmatch_type(): void
    {
        $user = User::factory()->create();
        $this->actingAsAuth($user);

        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "VERIFYEMAIL",
            "verify_address" => $user->email,
            "expired_at" => Carbon::now()->addMinutes(1),
            "verified_at" => Carbon::now(),
            "user_id" => $user->id
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "verify_type" => "VERIFYPHONENUMBER",
            "verify_update_value" => "update@gmail.com"
        ];

        $response = $this->postJson("/api/user/verify/user-login/update", $data);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "message",
                "errors" => [
                    "verify_update_value"
                ]
            ]);
    }

    /**
     * /api/user/verify/user-login/update
     * Cannot call user login update with unmatch request verify type
     */
    public function test_can_call_user_login_update(): void
    {
        $user = User::factory()->create();
        $this->actingAsAuth($user);

        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "VERIFYEMAIL",
            "verify_address" => $user->email,
            "expired_at" => Carbon::now()->addMinutes(1),
            "verified_at" => Carbon::now(),
            "user_id" => $user->id
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "verify_type" => "VERIFYEMAIL",
            "verify_update_value" => "update@gmail.com"
        ];

        $response = $this->postJson("/api/user/verify/user-login/update", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }

    /**
     * /api/user/password-update/update
     * Can call password update
     */
    public function test_can_call_user_password_update(): void
    {
        $user = User::factory()->create();
        $this->actingAsAuth($user);

        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "RESETPASSWORD",
            "verify_address" => $user->email,
            "expired_at" => Carbon::now()->addMinutes(1),
            "verified_at" => Carbon::now(),
            "user_id" => $user->id
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "verify_address" => $user->email,
            "password" => "updatePassword",
            "password_confirmation" => "updatePassword"
        ];

        $response = $this->postJson("/api/user/password-update/update", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }
}
