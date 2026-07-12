<?php

namespace Tests\Unit\API;

use App\Enums\VerificationCodeTypeEnum;
use App\Http\Interfaces\Repositories\API\UserRepositoryInterface;
use App\Http\Interfaces\Repositories\API\VerificationCodeRepositoryInterface;
use App\Http\Interfaces\Services\Admin\StoreAttachmentServiceInterface;
use App\Http\Interfaces\Services\API\SendVerificationCodeServiceInterface;
use App\Http\Interfaces\Services\API\UserServiceInterface;
use App\Http\Interfaces\Services\API\VerificationCodeServiceInterface;
use App\Http\Services\API\UserService;
use App\Models\VerificationCode;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;
use Tests\CleanUpTrait;
use Illuminate\Contracts\Auth\Authenticatable;

class UserServiceTest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    private Application $appMock;
    private UserRepositoryInterface $repository;
    private UserService $service;
    private SendVerificationCodeServiceInterface $sendVerificationCodeService;
    private VerificationCodeServiceInterface $verificationCodeService;
    private VerificationCode $verificationCodeModel;
    private Authenticatable $authMock;
    private VerificationCodeRepositoryInterface $verificationCodeRepository;
    private StoreAttachmentServiceInterface $storeAttachmentService;

    public function setUp(): void
    {
        error_reporting(E_ALL);
        $this->appMock = Mockery::mock(Application::class);

        $this->repository = Mockery::mock(UserRepositoryInterface::class);
        $this->verificationCodeService = Mockery::mock(VerificationCodeServiceInterface::class);
        $this->sendVerificationCodeService = Mockery::mock(SendVerificationCodeServiceInterface::class);
        $this->verificationCodeModel = Mockery::mock(VerificationCode::class);
        $this->verificationCodeRepository = Mockery::mock(VerificationCodeRepositoryInterface::class);
        $this->storeAttachmentService = Mockery::mock(StoreAttachmentServiceInterface::class);

        $this->authMock = Mockery::mock(Authenticatable::class);

        $this->service = new UserService($this->repository, $this->verificationCodeService, $this->sendVerificationCodeService, $this->verificationCodeRepository, $this->storeAttachmentService);
    }

    public function test_can_user_service_can_initiate(): void
    {
        $this->assertInstanceOf(UserServiceInterface::class, $this->service);
    }

    public function test_cannot_pass_with_invalid_old_password_verify(): void
    {
        $this->repository->shouldReceive("isSameOldPassword")->once()->with(Authenticatable::class, "password")->andReturn(false);

        $data = [
            "verify_type" => "VERIFYEMAIL",
            "verify_address" => "example@gmail.com",
            "old_password" => "password"
        ];

        $result = $this->service->requestUserLoginVerify($this->authMock, $data);

        $this->assertEquals([
            'status' => false,
            'message' => 'auth.NOT_MATCH_OLD_PASSWORD',
            'errors' => [
                'old_password' => [
                    'Not match old password'
                ]
            ]
        ], $result);
    }

    public function test_can_with_valid_old_password(): void
    {
        $this->ensureRepositoryCallIsSameOldPasswordAndReturn(true);
        $this->ensureVerificationCodeServicelCallStoreAndReturnModel();
        $this->ensureVerificationCodeModelCallCode();
        $this->ensureSendVerificationCodeServiceCallSendVerificationCode();
        $this->ensureVerificationCodeModelCallId();

        $data = [
            "verify_type" => VerificationCodeTypeEnum::VerifyEmail->value,
            "verify_address" => "example@gmail.com",
            "old_password" => "password"
        ];

        $result = $this->service->requestUserLoginVerify($this->authMock, $data);

        $this->assertEquals([
            "status" => true,
            "message" => "auth.REQUEST_VERIFY_CODE_SUCCESS",
            "verify_id" => "verify-id"
        ], $result);
    }

    public function test_can_throw_exception_request_user_login_verify(): void
    {
        $this->expectException(Exception::class);

        $data = [
            "verification_type" => "email",
            "verify_address" => "example@gmail.com",
            "old_password" => "password"
        ];

        $this->service->requestUserLoginVerify($this->authMock, $data);
    }

    public function test_can_throw_exception_request_user_login_verify_resend(): void
    {
        $this->expectException(Exception::class);

        $data = [
            "verify_id" => "verify-id"
        ];

        $this->service->requestUserLoginVerifyResend($this->authMock, $data);
    }

    public function test_can_call_request_user_login_verify_resend(): void
    {
        $this->ensureVerificationCodeRepositoryCallFindWithVerifyId();
        $this->ensureVerificationCodeModelCallType();
        $this->ensureVerificationCodeModelCallValue();
        $this->ensureVerificationCodeModelCallVerifyAddressAndReturn();
        $this->ensureVerificationCodeServicelCallStoreAndReturnModel();
        $this->ensureVerificationCodeModelCallId();
        $this->ensureVerificationCodeModelCallCode();
        $this->ensureSendVerificationCodeServiceCallSendVerificationCode();
        $this->ensureVerficationCodeRepositoryCallUpdate();

        $data = [
            "verify_id" => "verify-id"
        ];
        $result = $this->service->requestUserLoginVerifyResend($this->authMock, $data);

        $this->assertEquals([
            "status" => true,
            "message" => "auth.REQUEST_VERIFY_CODE_SUCCESS",
            "verify_id" => "verify-id"
        ], $result);
    }

    public function test_can_throw_exception_verify_user_login_update(): void
    {
        $this->expectException(Exception::class);
        $this->ensureAuthMockCallEmailAttribute();

        $data = [
            "verify_id" => "verify-id",
            "verify_type" => "VERIFYEMAIL",
            "verify_update_value" => "example@gmail.com"
        ];

        $this->service->verifyUserLoginUpdate($this->authMock, $data);
    }

    public function test_cannot_verify_user_login_update_not_verified(): void
    {
        $this->ensureAuthMockCallEmailAttribute();
        $this->ensureVerificationCodeServiceCallIsVerifyAndReturn(false);

        $data = [
            "verify_id" => "verify-id",
            "verify_type" => "VERIFYEMAIL",
            "verify_update_value" => "example@gmail.com"
        ];

        $result = $this->service->verifyUserLoginUpdate($this->authMock, $data);

        $this->assertEquals([
            "status" => false,
            "message" => "auth.user_login_not_verified"
        ], $result);
    }

    //email update
    public function test_can_call_verify_user_login_email_update(): void
    {
        $this->ensureAuthMockCallEmailAttribute();
        $this->ensureVerificationCodeServiceCallIsVerifyAndReturn(true);
        $this->ensureUserRepositoryCallUpdate();
        $this->ensureVerificationCodeRepositoryCallFindWithVerifyIdAndReturn();
        $this->ensureVerificationCodeRepositoryCallUpdate();

        $data = [
            "verify_id" => "verify-id",
            "verify_type" => "VERIFYEMAIL",
            "verify_update_value" => "example@gmail.com"
        ];

        $result = $this->service->verifyUserLoginUpdate($this->authMock, $data);

        $this->assertEquals([
            "status" => true,
            "message" => "auth.VERIFY_UPDATE_SUCCESS"
        ], $result);
    }

    //phone update
    public function test_can_call_verify_user_login_phone_update(): void
    {
        $this->ensureAuthMockCallPhoneNumberAttribute();
        $this->ensureVerificationCodeServiceCallIsVerifyWithPhoneAndReturn(true);
        $this->ensureUserRepositoryCallUpdateWithPhone();
        $this->ensureVerificationCodeRepositoryCallFindWithVerifyIdAndReturn();
        $this->ensureVerificationCodeRepositoryCallUpdate();

        $data = [
            "verify_id" => "verify-id",
            "verify_type" => "VERIFYPHONENUMBER",
            "verify_update_value" => "099999999"
        ];

        $result = $this->service->verifyUserLoginUpdate($this->authMock, $data);

        $this->assertEquals([
            "status" => true,
            "message" => "auth.VERIFY_UPDATE_SUCCESS"
        ], $result);
    }

    public function test_can_throw_exception_update_profile(): void
    {
        $this->expectException(Exception::class);

        $data = [
            "name" => "Example User",
            "email" => "example@gmail.com",
            "phone_number" => "099999999",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "HHHHH0000",
            "lang" => "zh",
            "profile_img_src" => "data:image/png;base64, iVBORw0KGgoAAAANSUhEUgAAATEAAADtCAYA"
        ];

        $this->service->updateProfile($this->authMock, $data);
    }

    public function test_can_call_update_profile(): void
    {
        $data = [
            "name" => "Example User",
            "email" => "example@gmail.com",
            "phone_number" => "099999999",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "HHHHH0000",
            "lang" => "zh",
            "profile_img_src" => "data:image/png;base64, iVBORw0KGgoAAAANSUhEUgAAATEAAADtCAYA"
        ];

        $this->ensureStoreAttachmentServiceCallStoreBase64Image();
        $this->repository->shouldReceive("update")->once()->with($this->authMock, array_merge($data, ["profile_img_src" => "img-path"]));

        $result = $this->service->updateProfile($this->authMock, $data);

        $this->assertEquals([
            'status' => true,
            'message' => 'auth.update_profile_success'
        ], $result);
    }

    public function test_can_call_logout(): void
    {
        $this->authMock->shouldReceive("currentAccessToken")->once()->andReturnSelf();
        $this->authMock->shouldReceive("delete")->once();

        $result = $this->service->logout($this->authMock);

        $this->assertEquals([
            'status' => true,
            'message' => 'auth.logout_success'
        ], $result);
    }

    public function test_can_call_delete_account(): void
    {
        $data = [
            "option" => "FOUNDANOTHERAPPTOUSE",
            "reason" => null
        ];
        $this->authMock->shouldReceive("update")->once()->with(["del_options" => $data]);
        $this->authMock->shouldReceive("currentAccessToken")->once()->andReturnSelf();
        $this->authMock->shouldReceive("delete")->twice();

        $result = $this->service->deleteAccount($this->authMock, $data);

        $this->assertEquals([
            'status' => true,
            'message' => 'auth.delete_success'
        ], $result);
    }

    protected function ensureStoreAttachmentServiceCallStoreBase64Image(): void
    {
        $this->storeAttachmentService->shouldReceive("storeBase64Image")->once()->with("data:image/png;base64, iVBORw0KGgoAAAANSUhEUgAAATEAAADtCAYA")->andReturn("img-path");
    }

    protected function ensureVerificationCodeServiceCallIsVerifyWithPhoneAndReturn($bool): void
    {
        $this->verificationCodeService->shouldReceive("isVerify")->once()->with("verify-id", "099999999", VerificationCodeTypeEnum::class)->andReturn($bool);
    }

    protected function ensureUserRepositoryCallUpdateWithPhone(): void
    {
        $now = now();
        Carbon::setTestNow($now);
        $updateRow = [
            "phone_number" => "099999999",
            "phone_number_verified_at" => $now
        ];

        $this->repository->shouldReceive("update")->once()->with($this->authMock, $updateRow);
    }

    protected function ensureVerificationCodeRepositoryCallUpdate(): void
    {
        $this->verificationCodeRepository->shouldReceive("update")->once()->with($this->verificationCodeModel, ["is_used" => true]);
    }

    protected function ensureVerificationCodeRepositoryCallFindWithVerifyIdAndReturn(): void
    {
        $this->verificationCodeRepository->shouldReceive("find")->once()->with("verify-id")->andReturn($this->verificationCodeModel);
    }

    protected function ensureUserRepositoryCallUpdate(): void
    {
        $now = now();
        Carbon::setTestNow($now);
        $updateRow = [
            "email" => "example@gmail.com",
            "email_verified_at" => $now
        ];

        $this->repository->shouldReceive("update")->once()->with($this->authMock, $updateRow);
    }

    protected function ensureAuthMockCallPhoneNumberAttribute(): void
    {
        $this->authMock->phone_number = "099999999";
    }

    protected function ensureAuthMockCallEmailAttribute(): void
    {
        $this->authMock->email = "example@gmail.com";
    }

    protected function ensureVerificationCodeServiceCallIsVerifyAndReturn($bool): void
    {
        $this->verificationCodeService->shouldReceive("isVerify")->once()->with("verify-id", "example@gmail.com", VerificationCodeTypeEnum::class)->andReturn($bool);
    }

    protected function ensureVerficationCodeRepositoryCallUpdate(): void
    {
        $this->verificationCodeRepository->shouldReceive("update")->once()->with($this->verificationCodeModel, ["is_used" => true]);
    }

    protected function ensureVerificationCodeModelCallVerifyAddressAndReturn(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("verify_address")->andReturn("example@gmail.com");
    }

    protected function ensureVerificationCodeModelCallValue(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("value")->andReturn("VERIFYEMAIL");
    }

    protected function ensureVerificationCodeModelCallType(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("type")->andReturnSelf();
    }

    protected function ensureVerificationCodeRepositoryCallFindWithVerifyId(): void
    {
        $this->verificationCodeRepository->shouldReceive("find")->once()->with("verify-id")->andReturn($this->verificationCodeModel);
    }

    protected function ensureRepositoryCallIsSameOldPasswordAndReturn($return): void
    {
        $this->repository->shouldReceive("isSameOldPassword")->once()->with(Authenticatable::class, "password")->andReturn($return);
    }

    protected function ensureVerificationCodeServicelCallStoreAndReturnModel(): void
    {
        $this->authMock->id = 123; // Set the property

        $this->verificationCodeService->shouldReceive("store")->once()->with([
            "user_id" => $this->authMock->id,
            "user_login" => "example@gmail.com",
        ], VerificationCodeTypeEnum::class)->andReturn($this->verificationCodeModel);
    }

    protected function ensureVerificationCodeModelCallCode(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("code")->andReturn(123456);
    }

    protected function ensureSendVerificationCodeServiceCallSendVerificationCode(): void
    {
        $this->sendVerificationCodeService->shouldReceive("sendVerificationCode")->once()->with("example@gmail.com", 123456, VerificationCodeTypeEnum::class, $this->authMock);
    }

    protected function ensureVerificationCodeModelCallId(): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("id")->andReturn("verify-id");
    }
}
