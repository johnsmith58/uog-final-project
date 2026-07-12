<?php

namespace Tests\Feature\Admin\Auth;

use App\Models\User;
use App\Models\VerificationCode;
use Carbon\Carbon;
use Tests\TestCase;
use Tests\CleanUpTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthAPITest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    public function setUp(): void
    {
        error_reporting(E_ALL);
        parent::setUp();
    }

    /**
     * api/auth/verify/request
     * Fail validation
     */
    public function test_cannot_pass_validation_register_verify_request_api(): void
    {
        $response = $this->postJson("/api/auth/verify/request", [], [
            "Accept" => "application/json",
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                "verification_type",
                "user_login",
                "verify_type"
            ]);
    }

    /**
     * api/auth/verify/request
     * Fail unique email validation
     */
    public function test_cannot_pass_unique_email_validation_register_verify_request_api(): void
    {
        User::factory()->create(["email" => "example@gmail.com"]);

        $data = [
            "verification_type" => "email",
            "user_login" => "example@gmail.com",
            "verify_type" => "REGISTER"
        ];
        $response = $this->postJson("/api/auth/verify/request", $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(["user_login"])
            ->assertJson([
                "message" => "The email has already been taken.",
                "errors" => [
                    "user_login" => [
                        "The email has already been taken."
                    ]
                ]
            ]);
    }

    /**
     * api/auth/verify/request
     * Success call
     */
    public function test_can_call_register_verify_request_api(): void
    {
        $data = [
            "verification_type" => "email",
            "user_login" => "example@gmail.com",
            "verify_type" => "REGISTER"
        ];
        $response = $this->postJson("/api/auth/verify/request", $data);

        $verificationCode = VerificationCode::first();

        $response->assertStatus(200)
            ->assertJson([
                "code" => 200,
                "message" => "Request Verify Code Successfully",
                "data" => [
                    "verify_id" => $verificationCode->id
                ]
            ]);

        $this->assertDatabaseHas('verification_codes', [
            'verify_address' => $data['user_login'],
        ]);
    }

    /**
     * /api/auth/verify/code
     * Fail full validation
     */
    public function test_can_validation_register_verify_code(): void
    {
        $response = $this->postJson("/api/auth/verify/code");

        $response->assertStatus(422)
            ->assertJsonValidationErrors(["verify_id"])
            ->assertJson([
                "message" => "The verify id field is required. (and 2 more errors)",
                "errors" => [
                    "verify_id" => [
                        "The verify id field is required."
                    ],
                    "verify_code" => [
                        "The verify code field is required."
                    ],
                    "verify_type" => [
                        "The verify type field is required."
                    ]
                ]
            ]);
    }

    /**
     * /api/auth/verify/code
     * Fail verify_id validation
     */
    public function test_can_validation_invalid_verify_id_register_verify_code(): void
    {
        $data = [
            "verify_id" => "verify-id",
            "verify_code" => 999999,
            "verify_type" => "REGISTER"
        ];

        $response = $this->postJson("/api/auth/verify/code", $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(["verify_id"])
            ->assertJson([
                "message" => "The selected verify id is invalid.",
                "errors" => [
                    "verify_id" => [
                        "The selected verify id is invalid."
                    ]
                ]
            ]);
    }

    /**
     * /api/auth/verify/code
     * Fail expired validation code
     */
    public function test_cannot_valid_expired_code_register_verify_code(): void
    {
        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "REGISTER",
            "verify_address" => "example@gmail.com",
            "expired_at" => Carbon::now()->subMinutes(1)
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "verify_code" => $verificationCode->code,
            "verify_type" => "REGISTER"
        ];

        $response = $this->postJson("/api/auth/verify/code", $data);

        $response->assertStatus(422)
            ->assertJson([
                "code" => 422,
                "message" => "Expired Verifcation Code"
            ]);
    }

    /**
     * /api/auth/verify/code
     * Fail invalid code
     */
    public function test_cannot_valid_wrong_code_register_verify_code(): void
    {
        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "REGISTER",
            "verify_address" => "example@gmail.com",
            "expired_at" => Carbon::now()->addMinutes(1)
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "verify_code" => 111111,
            "verify_type" => "REGISTER"
        ];

        $response = $this->postJson("/api/auth/verify/code", $data);

        $response->assertStatus(422)
            ->assertJson([
                "code" => 422,
                "message" => "Invalid Code"
            ]);
    }

    /**
     * /api/auth/verify/code
     * Success call with valid code
     */
    public function test_can_valid_code_register_verify_code(): void
    {
        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "REGISTER",
            "verify_address" => "example@gmail.com",
            "expired_at" => Carbon::now()->addMinutes(1)
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "verify_code" => 999999,
            "verify_type" => "REGISTER"
        ];

        $response = $this->postJson("/api/auth/verify/code", $data);

        $response->assertStatus(200)
            ->assertJson([
                "code" => 200,
                "message" => "Valid Code",
                "data" => [
                    "verify_id" => $verificationCode->id
                ]
            ]);
    }

    /**
     * /api/auth/verify/resend
     * Faild validation
     */
    public function test_can_validation_resend_verify_code(): void
    {
        $data = [
            "verify_id" => "verify-id"
        ];

        $response = $this->postJson("/api/auth/verify/resend", $data);

        $response->assertStatus(422)
            ->assertJson([
                "message" => "The selected verify id is invalid.",
                "errors" => [
                    "verify_id" => [
                        "The selected verify id is invalid."
                    ]
                ]
            ]);
    }

    /**
     * /api/auth/verify/code
     * Success call with valid verify-id
     */
    public function test_can_call_resend_verify_code(): void
    {
        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "REGISTER",
            "verify_address" => "example@gmail.com",
            "expired_at" => Carbon::now()->addMinutes(1)
        ]);

        $data = [
            "verify_id" => $verificationCode->id
        ];

        $response = $this->postJson("/api/auth/verify/resend", $data);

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
     * /api/auth/register
     * Faild validation
     */
    public function test_can_validation_user_register(): void
    {
        $response = $this->postJson("/api/auth/register", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                "verify_id",
                "name",
                "email",
                "dob",
                "gender",
                "identification_number",
                "password",
                "phone_number"
            ]);
    }

    /**
     * /api/auth/register
     * Faild verify_id invalid
     */
    public function test_can_validation_verify_id_user_register(): void
    {
        $response = $this->postJson("/api/auth/register", ["verify_id" => "fake-verify-id"]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                "verify_id"
            ]);
    }

    /**
     * /api/auth/register
     * Faild user login not verified
     */
    public function test_can_validation_user_login_not_verified_user_register(): void
    {
        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "REGISTER",
            "verify_address" => "example@gmail.com",
            "expired_at" => Carbon::now()->addMinutes(1)
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "name" => "Example User",
            "email" => "example@gmail.com",
            "phone_number" => "099999999",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "999999",
            "password" => "12345678",
            "password_confirmation" => "12345678"
        ];

        $response = $this->postJson("/api/auth/register", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }

    /**
     * /api/auth/register
     * Can call User register
     */
    public function test_can_user_register(): void
    {
        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "REGISTER",
            "verify_address" => "example@gmail.com",
            "expired_at" => Carbon::now()->addMinutes(1),
            "verified_at" => Carbon::now()
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "name" => "Example User",
            "email" => $verificationCode->verify_address,
            "phone_number" => "099999999",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "999999",
            "password" => "12345678",
            "password_confirmation" => "12345678"
        ];

        $response = $this->postJson("/api/auth/register", $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                "code",
                "message",
                "token",
                "data"
            ]);
    }

    /**
     * /api/auth/verify/request
     * Faild user not found password request
     */
    public function test_can_validation_user_not_found_password_request_verify(): void
    {
        $data = [
            "verification_type" => "email",
            "user_login" => "notfoudn@gmail.com",
            "verify_type" => "RESETPASSWORD"
        ];

        $response = $this->postJson("/api/auth/verify/request", $data);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }

    /**
     * /api/auth/verify/request
     * Faild validation
     */
    public function test_can_validation_password_request_verify(): void
    {
        $response = $this->postJson("/api/auth/verify/request", []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "message",
                "errors" => [
                    "verification_type",
                    "verify_type",
                    "user_login"
                ]
            ]);
    }

    /**
     * /api/auth/verify/request
     * Faild validation invalid verify_id and verify_type
     */
    public function test_can_validation_invalid_verify_id_and_verify_type_password_request_verify(): void
    {
        $data = [
            "verification_type" => "email1",
            "user_login" => "notfoudn@gmail.com",
            "verify_type" => "REGISTER1"
        ];

        $response = $this->postJson("/api/auth/verify/request", $data);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "message",
                "errors" => [
                    "verification_type",
                    "verify_type",
                    "user_login"
                ]
            ]);
    }

    /**
     * /api/auth/verify/request
     * Can call password verify
     */
    public function test_can_call_password_request_verify(): void
    {
        $user = User::factory()->create();
        $data = [
            "verification_type" => "email",
            "user_login" => $user->email,
            "verify_type" => "RESETPASSWORD"
        ];

        $response = $this->postJson("/api/auth/verify/request", $data);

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
     * /api/auth/verify/code
     * Can call password verify code
     */
    public function test_can_call_password_verify_code(): void
    {
        $user = User::factory()->create();
        $verificationCode = VerificationCode::create([
            "verify_type" => "email",
            "code" => 999999,
            "type" => "RESETPASSWORD",
            "verify_address" => $user->email,
            "expired_at" => Carbon::now()->addMinutes(1)
        ]);

        $data = [
            "verify_id" => $verificationCode->id,
            "verify_code" => 999999,
            "verify_type" => "RESETPASSWORD"
        ];

        $response = $this->postJson("/api/auth/verify/code", $data);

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
     * /api/auth/auth/password-reset/reset-update
     * Can validation password update
     */
    public function test_can_validation_update_password(): void
    {
        $response = $this->postJson("/api/auth/password-reset/reset-update", []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "message",
                "errors" => [
                    "verify_id",
                    "verify_address",
                    "password"
                ]
            ]);
    }

    /**
     * /api/auth/auth/password-reset/reset-update
     * Can call update password
     */
    public function test_can_call_update_password(): void
    {
        $user = User::factory()->create();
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
            "password" => "newPassword",
            "password_confirmation" => "newPassword"
        ];

        $response = $this->postJson("/api/auth/password-reset/reset-update", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }

    /**
     * /api/auth/login
     * Can validation
     */
    public function test_can_validation_login_user(): void
    {
        $response = $this->postJson("/api/auth/login", []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                "message",
                "errors" => [
                    "user_login",
                    "password"
                ]
            ]);
    }

    /**
     * /api/auth/login
     * Cannot login with wrong credentials
     */
    public function test_cannot_with_wrong_credentials_login_user(): void
    {
        $user = User::factory()->create();
        $data = [
            "user_login" => $user->email,
            "password" => "wrongPassword"
        ];
        $response = $this->postJson("/api/auth/login", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }

    /**
     * /api/auth/login
     * Cannot login unactivate user
     */
    public function test_cannot_login_unactivate_login_user(): void
    {
        $user = User::factory(['is_active' => false])->create();
        $data = [
            "user_login" => $user->email,
            "password" => "password"
        ];
        $response = $this->postJson("/api/auth/login", $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }

    /**
     * /api/auth/login
     * Can login with correct credentials
     */
    public function test_can_login_user(): void
    {
        $user = User::factory()->create();
        $data = [
            "user_login" => $user->email,
            "password" => "password"
        ];
        $response = $this->postJson("/api/auth/login", $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                "code",
                "message",
                "token",
                "data"
            ]);
    }

    /**
     * /api/user/logout
     * Can call logout
     */
    public function test_can_call_logout_user(): void
    {
        $this->actingAsAuth();

        $response = $this->postJson("/api/user/logout");

        $response->assertStatus(200)
            ->assertJsonStructure([
                "code",
                "message"
            ]);
    }
}
