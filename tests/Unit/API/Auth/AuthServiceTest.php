<?php

namespace Tests\Unit\API\Auth;

use App\Enums\TokenAbility;
use App\Enums\VerificationCodeTypeEnum;
use App\Enums\VerifyTypeEnum;
use App\Http\Interfaces\Repositories\API\AuthRepositoryInterface;
use App\Http\Interfaces\Repositories\API\VerificationCodeRepositoryInterface;
use App\Http\Interfaces\Services\API\AuthServiceInterface;
use App\Http\Interfaces\Services\API\SendVerificationCodeServiceInterface;
use App\Http\Interfaces\Services\API\VerificationCodeServiceInterface;
use App\Http\Services\API\AuthService;
use App\Models\User;
use App\Models\VerificationCode;
use Carbon\Carbon;
use Exception;
use Tests\TestCase;
use Illuminate\Contracts\Foundation\Application;
use Tests\CleanUpTrait;
use Mockery;
use ReflectionClass;

class AuthServiceTest extends TestCase
{
    use CleanUpTrait;

    private Application $appMock;
    private User $userModel;
    private VerificationCode $verificationCodeModel;
    private AuthService $authService;
    private AuthRepositoryInterface $authRepository;
    private VerificationCodeServiceInterface $verificationCodeService;
    private SendVerificationCodeServiceInterface $sendVerificationCodeService;
    private VerificationCodeRepositoryInterface $verificationCodeRepository;

    protected $app;
    protected $acExpirationProperty, $rtExpirationProperty;

    public function setUp(): void
    {
        //add config able to use in testcase
        $this->app = require __DIR__.'/../../../../bootstrap/app.php';
        $this->app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

        $this->app->make('config');

        $this->appMock = Mockery::mock(Application::class);
        $this->userModel = Mockery::mock(User::class);
        $this->verificationCodeModel = Mockery::mock(VerificationCode::class);

        $this->authRepository = Mockery::mock(AuthRepositoryInterface::class);
        $this->verificationCodeService = Mockery::mock(VerificationCodeServiceInterface::class);
        $this->sendVerificationCodeService = Mockery::mock(SendVerificationCodeServiceInterface::class);
        $this->verificationCodeRepository = Mockery::mock(VerificationCodeRepositoryInterface::class);

        $this->authService = new AuthService($this->authRepository, $this->verificationCodeService, $this->sendVerificationCodeService, $this->verificationCodeRepository);

        //add class private value
        $reflection = new ReflectionClass($this->authService);
        $acExpirationProperty = $reflection->getProperty('acExpiration');
        $acExpirationProperty->setAccessible(true);
        $acExpirationProperty->setValue($this->authService, config('sanctum.ac_expiration'));
        $this->acExpirationProperty = $acExpirationProperty->getValue($this->authService);

        $rtExpirationProperty = $reflection->getProperty('rtExpiration');
        $rtExpirationProperty->setAccessible(true);
        $rtExpirationProperty->setValue($this->authService, config('sanctum.rt_expiration'));
        $this->rtExpirationProperty = $rtExpirationProperty->getValue($this->authService);

        $this->assertEquals(config('sanctum.ac_expiration'), $acExpirationProperty->getValue($this->authService));
        $this->assertEquals(config('sanctum.rt_expiration'), $rtExpirationProperty->getValue($this->authService));
    }

    public function test_can_authservice_can_initiate(): void
    {
        $this->assertInstanceOf(AuthServiceInterface::class, $this->authService);
    }

    public function test_can_register_user(): void
    {
        $this->ensureVerificationCodeServiceCallIsVerifyAndReturn(true);

        $data = [
            "verify_id" => "verify-id",
            "name" => "Example User",
            "email" => "example@gmil.com",
            "phone_number" => "091111111",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "AF123456",
            "password" => "password",
            "email_verified_at" => Carbon::now()
        ];

        $this->authRepository->shouldReceive("store")->once()->andReturn($this->userModel);
        $this->ensuerUserModelGenerateAccessAndRefreshToken();

        $this->verificationCodeRepository->shouldReceive("find")->once()->with("verify-id")->andReturn($this->verificationCodeModel);
        $this->ensureVerficationCodeRepositoryCallUpdateForIsUsed();

        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("verify_type")->andReturn(VerifyTypeEnum::Email);


        $result = $this->authService->register($data);

        $this->assertEquals([
            'status' => true,
            'message' => 'auth.register_success',
            'token' => "token-xxxx",
            'refresh_token' => 'refresh-token-xxxx'
        ], $result);
    }

    protected function ensureVerficationCodeRepositoryCallUpdateForIsUsed(): void
    {
        $this->verificationCodeRepository->shouldReceive("update")->once()->with($this->verificationCodeModel, ['is_used' => true])->andReturn($this->verificationCodeModel);
    }

    protected function ensureVerificationCodeServiceCallIsVerifyAndReturn($return): void
    {
        $this->verificationCodeService->shouldReceive("isVerify")->once()->with("verify-id", "example@gmil.com", VerificationCodeTypeEnum::Register)->andReturn($return);
    }

    public function test_cannot_regsiter_with_not_verify_user_login(): void
    {
        $this->ensureVerificationCodeServiceCallIsVerifyAndReturn(false);

        $data = [
            "verify_id" => "verify-id",
            "name" => "Example User",
            "email" => "example@gmil.com",
            "phone_number" => "091111111",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "AF123456",
            "password" => "password"
        ];


        $result = $this->authService->register($data);

        $this->assertEquals([
            'status' => false,
            'message' => 'auth.user_login_not_verified'
        ], $result);
    }

    public function test_cannot_register_user(): void
    {
        $this->expectException(Exception::class);

        $data = [
            "verify_id" => "verify-id",
            "name" => "Example User",
            "email" => "example@gmil.com",
            "phone_number" => "091111111",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "AF123456",
            "password" => "password"
        ];

        $this->authService->register($data);
    }

    public function test_can_verify_request(): void
    {
        $data = [
            "verification_type" => "email",
            "user_login" => "example@gmail.com",
            "verify_type" => VerificationCodeTypeEnum::Register->value
        ];

        $this->verificationCodeService->shouldReceive("store")->once()->with($data, VerificationCodeTypeEnum::class)->andReturn($this->verificationCodeModel);

        $this->sendVerificationCodeService->shouldReceive("sendVerificationCode")->once();

        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("code")->andReturn(1223456);
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("id")->andReturn("verify-id");

        $result = $this->authService->verifyRequest($data);

        $this->assertEquals([
            "status" => true,
            "message" => "auth.REQUEST_VERIFY_CODE_SUCCESS",
            "verify_id" => "verify-id"
        ], $result);
    }

    public function test_can_valid_verify_code(): void
    {
        $data = [
            "verify_id" => "67919865-157f-4f04-a195-c1894052e830",
            "verify_code" => 123456,
            "verify_type" => VerificationCodeTypeEnum::Register->value
        ];

        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with($data, VerificationCodeTypeEnum::class)->andReturn(['message' => 'auth.VALID_CODE', 'data' => $this->verificationCodeModel]);

        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("id")->andReturn('verify-id');

        $result = $this->authService->verifyCode($data);

        $this->assertEquals([
            "status" => true,
            "message" => "auth.VALID_CODE",
            "verify_id" => "verify-id"
        ], $result);
    }

    public function test_cannot_invalid_verify_code(): void
    {
        $data = [
            "verify_id" => "67919865-157f-4f04-a195-c1894052e830",
            "verify_code" => 123456,
            "verify_type" => VerificationCodeTypeEnum::Register->value
        ];

        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with($data, VerificationCodeTypeEnum::class)->andReturn(['message' => 'auth.INVALID_CODE', 'data' => $this->verificationCodeModel]);

        $result = $this->authService->verifyCode($data);

        $this->assertEquals([
            "status" => false,
            "message" => "auth.INVALID_CODE"
        ], $result);
    }

    public function test_cannot_expired_verify_code(): void
    {
        $data = [
            "verify_id" => "67919865-157f-4f04-a195-c1894052e830",
            "verify_code" => 123456,
            "verify_type" => VerificationCodeTypeEnum::Register->value
        ];

        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with($data, VerificationCodeTypeEnum::class)->andReturn(['message' => 'auth.EXPRIED_VERIFICATION_CODE', 'data' => $this->verificationCodeModel]);

        $result = $this->authService->verifyCode($data);

        $this->assertEquals([
            "status" => false,
            "message" => "auth.EXPRIED_VERIFICATION_CODE"
        ], $result);
    }

    public function test_cannot_not_have_verify_code(): void
    {
        $data = [
            "verify_id" => "67919865-157f-4f04-a195-c1894052e830",
            "verify_code" => 123456,
            "verify_type" => VerificationCodeTypeEnum::Register->value
        ];

        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with($data, VerificationCodeTypeEnum::class)->andReturn(['message' => 'auth.NOT_FOUND_VERIFICATION_CODE', 'data' => $this->verificationCodeModel]);

        $result = $this->authService->verifyCode($data);

        $this->assertEquals([
            "status" => false,
            "message" => "auth.NOT_FOUND_VERIFICATION_CODE"
        ], $result);
    }

    public function test_cannot_login_with_incorrect_credential(): void
    {
        $this->ensureAuthRepositoryCallIsValidLoginAndReturnFalse();

        $data = [
            "user_login" => "example@gmail.com",
            "password" => "password"
        ];

        $result = $this->authService->login($data);

        $this->assertEquals([
            "status" => false,
            "message" => "auth.login_fail"
        ], $result);
    }

    public function test_cannot_login_if_email_not_verified(): void
    {
        $this->ensureAuthRepositoryCallIsValidLoginAndReturnUserModelMock();
        $this->ensureUserModelMockCallEmailVerifiedAt(null);

        $data = [
            "user_login" => "example@gmail.com",
            "password" => "password"
        ];

        $result = $this->authService->login($data);

        $this->assertEquals([
            "status" => false,
            "message" => "auth.not_verified"
        ], $result);
    }

    public function test_can_login_with_correct_credential(): void
    {
        $this->ensureAuthRepositoryCallIsValidLoginAndReturnUserModel();
        $this->ensureUserModelMockCallEmailVerifiedAt(Carbon::now());
        $this->ensuerUserModelGenerateAccessAndRefreshToken();
        $this->ensureUserModelCallIsActive();

        $data = [
            "user_login" => "example@gmail.com",
            "password" => "password"
        ];

        $result = $this->authService->login($data);

        $this->assertEquals([
            'status' => true,
            'token' => 'token-xxxx',
            'refresh_token' => 'refresh-token-xxxx',
            'message' => 'auth.login_success'
        ], $result);
    }

    protected function ensureUserModelCallIsActive(): void
    {
        $this->userModel->shouldReceive('getAttribute')->with('is_active')->andReturn(true);
    }

    public function test_can_password_reset_update_with_verify_id(): void
    {
        $this->ensureVerficationCodeRepositoryCallUpdateForIsUsed();

        $this->verificationCodeService->shouldReceive("isVerify")->once()->with("verify-id", "example@gmail.com", VerificationCodeTypeEnum::ResetPassword)->andReturn(true);
        $this->verificationCodeRepository->shouldReceive("find")->once()->with("verify-id")->andReturn($this->verificationCodeModel);
        $this->verificationCodeModel->shouldReceive("getAttribute")->with("user")->andReturn($this->userModel);

        $this->userModel->shouldReceive("tokens")->once()->andReturnSelf();
        $this->userModel->shouldReceive("delete")->once();

        $this->ensureAuthRepositoryCallPasswordUpdate(true);

        $data = [
            "verify_id" => "verify-id",
            "verify_address" => "example@gmail.com",
            "password" => "password",
            "confirm_password" => "password",
        ];

        $result = $this->authService->passwordResetUpdate($data);

        $this->assertEquals([
            'status' => true,
            'message' => 'auth.password_update_success'
        ], $result);
    }

    public function test_cannot_password_reset_update_with_user_login_not_verified(): void
    {
        $this->verificationCodeService->shouldReceive("isVerify")->once()->with("verify-id", "example@gmail.com", VerificationCodeTypeEnum::ResetPassword)->andReturn(false);

        $data = [
            "verify_id" => "verify-id",
            "verify_address" => "example@gmail.com",
            "password" => "password",
            "confirm_password" => "password",
        ];

        $result = $this->authService->passwordResetUpdate($data);

        $this->assertEquals([
            'status' => false,
            'message' => 'auth.user_login_not_verified'
        ], $result);
    }

    public function test_cannot_password_reset_update_with_exception(): void
    {
        $this->expectException(Exception::class);

        $data = [
            "verify_id" => "verify-id",
            "verify_address" => "example@gmail.com",
            "password" => "password",
            "confirm_password" => "password",
        ];

        $this->authService->passwordResetUpdate($data);
    }

    protected function ensureAuthRepositoryCallPasswordUpdate($status): void
    {
        $this->authRepository->shouldReceive("passwordUpdate")->once()->with(User::class, "password")->andReturn($status);
    }

    protected function ensureVerificationCodeServiceMockPasswordResetCallIsVerifyWithCodeAndReturnValid(): void
    {
        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with([
            "verify_id" => "verify-id",
            "verify_code" => 123456,
            "password" => "password",
            "confirm_password" => "password"
        ], VerificationCodeTypeEnum::ResetPassword)->andReturn(['message' => 'auth.VALID_CODE', 'data' => $this->verificationCodeModel]);
    }

    protected function ensureVerificationCodeServiceMockCallIsVerifyWithPasswordResetCodeAndReturnInValidNotFound(): void
    {
        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with([
            "verify_id" => "verify-id",
            "verify_code" => 123456,
            "password" => "password",
            "confirm_password" => "password"
        ], VerificationCodeTypeEnum::ResetPassword)->andReturn(['message' => 'auth.NOT_FOUND_VERIFICATION_CODE']);
    }


    protected function ensureVerificationCodeServiceMockCallIsVerifyWithPasswordResetCodeAndReturnInValidIncorrect(): void
    {
        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with([
            "verify_id" => "verify-id",
            "verify_code" => 123456,
            "password" => "password",
            "confirm_password" => "password"
        ], VerificationCodeTypeEnum::ResetPassword)->andReturn(['message' => 'auth.INVALID_CODE']);
    }

    protected function ensureVerificationCodeServiceMockCallIsVerifyWithPasswordResetCodeAndReturnInValidExpired(): void
    {
        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with([
            "verify_id" => "verify-id",
            "verify_code" => 123456,
            "password" => "password",
            "confirm_password" => "password"
        ], VerificationCodeTypeEnum::ResetPassword)->andReturn(['message' => 'auth.EXPRIED_VERIFICATION_CODE']);
    }

    protected function ensureSendVerificationCodeServiceCallSendVerificationCodeAndReturn(): void
    {
        $this->sendVerificationCodeService->shouldReceive("sendVerificationCode")->once()->with($this->userModel, 123456, VerificationCodeTypeEnum::ResetPassword);
    }

    protected function ensureVerificationCodeModelCallIdAndReturn(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("id")->andReturn("verify-id");
    }

    protected function ensureVerificationCodeModelCallCodeAndReturn(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("code")->andReturn(123456);
    }

    protected function ensureVerifcationCodeServiceMockCallStoreWithUserIdAdndReturnVerificationModel(): void
    {
        $this->verificationCodeService->shouldReceive("store")->once()->with("user-id", VerificationCodeTypeEnum::ResetPassword)->andReturn($this->verificationCodeModel);
    }

    protected function ensureUserModelCallIdAndReturnUserId(): void
    {
        $this->userModel->shouldReceive("getAttribute")->once()->with("id")->andReturn("user-id");
    }

    protected function ensureAuthRepositoryCallFindWithUserLoginAndReturnUserModel(): void
    {
        $this->authRepository->shouldReceive("findWithUserLogin")->once()->with("example@gmail.com")->andReturn($this->userModel);
    }

    protected function ensureAuthRepositoryCallFindWithUserLoginAndReturnNull(): void
    {
        $this->authRepository->shouldReceive("findWithUserLogin")->once()->with("example@gmail.com")->andReturnNull();
    }

    protected function ensureAuthRepositoryCallIsValidLoginAndReturnUserModel(): void
    {
        $this->authRepository->shouldReceive("isValidLogin")->once()->with(["user_login" => "example@gmail.com", "password" => "password"])->andReturn($this->userModel);
    }

    protected function ensureUserModelMockCallEmailVerifiedAt($status): void
    {
        $this->userModel->shouldReceive("getAttribute")->once()->with("email_verified_at")->andReturn($status);
    }

    protected function ensureAuthRepositoryCallIsValidLoginAndReturnUserModelMock(): void
    {
        $this->authRepository->shouldReceive("isValidLogin")->once()->with(["user_login" => "example@gmail.com", "password" => "password"])->andReturn($this->userModel);
    }

    protected function ensureAuthRepositoryCallIsValidLoginAndReturnFalse(): void
    {
        $this->authRepository->shouldReceive("isValidLogin")->once()->with(["user_login" => "example@gmail.com", "password" => "password"])->andReturn(false);
    }

    protected function ensureVerificationCodeServiceMockCallIsVerifyWithCodeAndReturnInValidNotFound(): void
    {
        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with(["verify_id" => "67919865-157f-4f04-a195-c1894052e830", "verify_code" => 123456], VerificationCodeTypeEnum::Register)->andReturn(['message' => 'auth.NOT_FOUND_VERIFICATION_CODE']);
    }

    protected function ensureVerificationCodeServiceMockCallIsVerifyWithCodeAndReturnInValidIncorrect(): void
    {
        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with(["verify_id" => "67919865-157f-4f04-a195-c1894052e830", "verify_code" => 123456], VerificationCodeTypeEnum::Register)->andReturn(['message' => 'auth.INVALID_CODE']);
    }

    protected function ensureVerificationCodeServiceMockCallIsVerifyWithCodeAndReturnInValidExpired(): void
    {
        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with(["verify_id" => "67919865-157f-4f04-a195-c1894052e830", "verify_code" => 123456], VerificationCodeTypeEnum::Register)->andReturn(['message' => 'auth.EXPRIED_VERIFICATION_CODE']);
    }

    protected function ensureAuthRepositoryCallUpdateVerified(): void
    {
        $this->userModel->shouldReceive('createToken')
            ->once()
            ->with('access_token', [TokenAbility::ACCESS_API->value], Mockery::type(Carbon::class))
            ->andReturnSelf(); // Return the user mock itself to chain the call to getAttribute

        // Mock the getAttribute method to return the plainTextToken
        $this->userModel->shouldReceive('getAttribute')
            ->once()
            ->with('plainTextToken')
            ->andReturn('token-xxxx'); // Return the desired token value

        // Similarly, mock the creation of the refresh token
        $this->userModel->shouldReceive('createToken')
            ->once()
            ->with('refresh_token', [TokenAbility::ISSUE_ACCESS_TOKEN->value], Mockery::type(Carbon::class))
            ->andReturnSelf();

        $this->userModel->shouldReceive('getAttribute')
            ->once()
            ->with('plainTextToken')
            ->andReturn('refresh-token-xxxx');
    }

    protected function ensuerUserModelGenerateAccessAndRefreshToken(): void
    {
        $this->userModel->shouldReceive('createToken')
            ->once()
            ->with('access_token', [TokenAbility::ACCESS_API->value], Mockery::type(Carbon::class))
            ->andReturnSelf(); // Return the user mock itself to chain the call to getAttribute

        // Mock the getAttribute method to return the plainTextToken
        $this->userModel->shouldReceive('getAttribute')
            ->once()
            ->with('plainTextToken')
            ->andReturn('token-xxxx'); // Return the desired token value

        // Similarly, mock the creation of the refresh token
        $this->userModel->shouldReceive('createToken')
            ->once()
            ->with('refresh_token', [TokenAbility::ISSUE_ACCESS_TOKEN->value], Mockery::type(Carbon::class))
            ->andReturnSelf();

        $this->userModel->shouldReceive('getAttribute')
            ->once()
            ->with('plainTextToken')
            ->andReturn('refresh-token-xxxx');
    }

    protected function ensureUserModelMockCreateTokenAndReturnPlainTextToken(): void
    {
        $this->userModel->shouldReceive('createToken')
            ->once()
            ->with('access_token', [TokenAbility::ACCESS_API->value], Mockery::type(Carbon::class))
            ->andReturnSelf(); // Return the user mock itself to chain the call to getAttribute

        // Mock the getAttribute method to return the plainTextToken
        $this->userModel->shouldReceive('getAttribute')
            ->once()
            ->with('plainTextToken')
            ->andReturn('token-xxxx'); // Return the desired token value
    }

    protected function ensureVerificationCodeModelMockCallUserRelationAndReturnUserModelMock(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("user")->andReturn($this->userModel);
    }

    protected function ensureVerificationCodeServiceMockCallIsVerifyWithCodeAndReturnValid(): void
    {
        $this->verificationCodeService->shouldReceive("isVerifyWithCode")->once()->with(["verify_id" => "67919865-157f-4f04-a195-c1894052e830", "verify_code" => 123456, "verify_type" => VerificationCodeTypeEnum::Register], VerificationCodeTypeEnum::Register)->andReturn(['message' => 'auth.VALID_CODE', 'data' => $this->verificationCodeModel]);
    }

    protected function ensureSendVerificationCodeServiceCallSendVerificationCodeWithData(): void
    {
        $this->sendVerificationCodeService->shouldReceive("sendVerificationCode")->once()->with($this->userModel, 123456, VerificationCodeTypeEnum::Register->value);
    }

    protected function ensureUseModelMockGetAttributeCallID($id): void
    {
        $this->userModel->shouldReceive("getAttribute")->once()->with("id")->andReturn($id);
    }

    protected function ensureAuthRepositoryMockCallStoreWithData($data): void
    {
        $this->authRepository->shouldReceive("store")->with($data)->once()->andReturn($this->userModel);
    }

    protected function ensureVerificationCodeServiceMockCallStoreWithData($id): void
    {
        $this->verificationCodeService->shouldReceive("store")->once()->with($id, VerificationCodeTypeEnum::Register)->andReturn($this->verificationCodeModel);
    }

    protected function ensureVerificationCodeModelMockGetAttributeCallID($id): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->with("id")->once()->andReturn($id);
    }

    protected function ensureVerificationCodeModelMockGetAttributeCallCode(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->with("code")->once()->andReturn(123456);
    }
}
