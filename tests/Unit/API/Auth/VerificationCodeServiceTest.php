<?php

namespace Tests\Unit\API\Auth;

use App\Enums\VerificationCodeTypeEnum;
use App\Http\Interfaces\Repositories\API\VerificationCodeRepositoryInterface;
use App\Http\Interfaces\Services\API\VerificationCodeServiceInterface;
use App\Http\Services\API\VerificationCodeService;
use App\Models\VerificationCode;
use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\TestCase;
use Tests\CleanUpTrait;
use Illuminate\Contracts\Foundation\Application;
use Mockery;

class VerificationCodeServiceTest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    private Application $appMock;
    private VerificationCode $verificationCodeModel;
    private VerificationCodeService $verificationCodeService;
    private VerificationCodeRepositoryInterface $verificationCodeRepository;

    public function setUp(): void
    {
        $this->appMock = Mockery::mock(Application::class);
        $this->verificationCodeModel = Mockery::mock(VerificationCode::class);
        $this->verificationCodeService = Mockery::mock(VerificationCodeService::class);

        $this->verificationCodeRepository = Mockery::mock(VerificationCodeRepositoryInterface::class);

        $this->verificationCodeService = new VerificationCodeService($this->verificationCodeRepository);
    }

    public function test_can_verification_code_service_can_initiate(): void
    {
        $this->assertInstanceOf(VerificationCodeServiceInterface::class, $this->verificationCodeService);
    }

    public function test_can_store_verification_code(): void
    {
        $this->ensureVerificationCodeRepositoryCallStore(new VerificationCode);

        $data = [
            'user_id' => 'user-id',
            'user_login' => 'example@gmail.com',
            'expired_at' => Carbon::now()->addMinutes(5)
        ];

        $result = $this->verificationCodeService->store($data, VerificationCodeTypeEnum::Register);

        $this->assertInstanceOf(VerificationCode::class, $result);
    }

    public function test_cannot_store_verification_code_throw_exception(): void
    {
        $this->expectException(Exception::class);

        $data = [
            'user_id' => 'user-id',
            'user_login' => 'example@gmail.com',
            'expired_at' => Carbon::now()->addMinutes(5)
        ];

        $this->verificationCodeService->store($data, VerificationCodeTypeEnum::Register);
    }

    public function test_cannot_verify_with_code_not_found_model(): void
    {
        $this->ensureVerficationCodeRepositoryCallWhereIsUsed();
        $this->ensureVerificationCodeRepositoryCallWhereWithVerifyId();
        $this->ensureVerificationCodeRepositoryCallWhereWithType(VerificationCodeTypeEnum::Register);
        $this->ensureVerificationCodeRepositoryCallQuery();
        $this->ensureVerificationCodeRepositorCallWhereVerified();
        $this->ensureVerificationCodeRepositoryCallFirstAndReturn(false);

        $data = [
            "verify_code" => 123456,
            "verify_id" => "verify-id"
        ];

        $result = $this->verificationCodeService->isVerifyWithCode($data, VerificationCodeTypeEnum::Register);

        $this->assertEquals(["message" => "auth.NOT_FOUND_VERIFICATION_CODE"], $result);
    }

    protected function ensureVerficationCodeRepositoryCallWhereIsUsed(): void
    {
        $this->verificationCodeRepository->shouldReceive("where")->once()->with("is_used", false)->andReturnSelf();
    }

    protected function ensureVerificationCodeRepositorCallWhereVerified(): void
    {
        $this->verificationCodeRepository->shouldReceive("where")->once()->with("verified_at", null)->andReturnSelf();
    }

    public function test_cannot_verify_with_code_expired_code(): void
    {
        $this->ensureVerficationCodeRepositoryCallWhereIsUsed();
        $this->ensureVerificationCodeRepositoryCallWhereWithVerifyId();
        $this->ensureVerificationCodeRepositoryCallWhereWithType(VerificationCodeTypeEnum::Register);
        $this->ensureVerificationCodeRepositoryCallQuery();

        $this->ensureVerificationCodeRepositorCallWhereVerified();
        $this->ensureVerificationCodeRepositoryCallFirstAndReturn($this->verificationCodeModel);

        $this->ensureVerificationCodeModelCallExpiredAt(true);

        $data = [
            "verify_code" => 123456,
            "verify_id" => "verify-id"
        ];

        $result = $this->verificationCodeService->isVerifyWithCode($data, VerificationCodeTypeEnum::Register);

        $this->assertEquals(["message" => "auth.EXPRIED_VERIFICATION_CODE"], $result);
    }

    public function test_cannot_verify_with_invalid_code(): void
    {
        $this->ensureVerficationCodeRepositoryCallWhereIsUsed();
        $this->ensureVerificationCodeRepositoryCallWhereWithVerifyId();
        $this->ensureVerificationCodeRepositoryCallWhereWithType(VerificationCodeTypeEnum::Register);
        $this->ensureVerificationCodeRepositoryCallQuery();
        $this->ensureVerificationCodeRepositorCallWhereVerified();

        $this->ensureVerificationCodeRepositoryCallFirstAndReturn($this->verificationCodeModel);

        $this->ensureVerificationCodeModelCallExpiredAt(false);

        $this->ensureVerificationCodeModelCallCode(356987);

        $data = [
            "verify_code" => 123456,
            "verify_id" => "verify-id"
        ];

        $result = $this->verificationCodeService->isVerifyWithCode($data, VerificationCodeTypeEnum::Register);

        $this->assertEquals(["message" => "auth.INVALID_CODE"], $result);
    }

    public function test_can_verify_with_valid_code(): void
    {
        $this->ensureVerficationCodeRepositoryCallWhereIsUsed();
        $this->ensureVerificationCodeRepositoryCallWhereWithVerifyId();
        $this->ensureVerificationCodeRepositoryCallWhereWithType(VerificationCodeTypeEnum::Register);
        $this->ensureVerificationCodeRepositoryCallQuery();

        $this->ensureVerificationCodeRepositorCallWhereVerified();
        $this->ensureVerificationCodeRepositoryCallFirstAndReturn($this->verificationCodeModel);

        $this->ensureVerificationCodeModelCallExpiredAt(false);

        $this->ensureVerificationCodeModelCallCode(123456);

        $this->verificationCodeRepository->shouldReceive("update")->once();

        $data = [
            "verify_code" => 123456,
            "verify_id" => "verify-id"
        ];

        $result = $this->verificationCodeService->isVerifyWithCode($data, VerificationCodeTypeEnum::Register);

        $this->assertEquals(["message" => "auth.VALID_CODE", "data" => $this->verificationCodeModel], $result);
    }

    protected function ensureVerificationCodeModelCallDelete(): void
    {
        $this->verificationCodeModel->shouldReceive("delete")->once();
    }

    protected function ensureVerificationCodeModelCallCode($return): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("code")->andReturn($return);
    }

    protected function ensureVerificationCodeModelCallExpiredAt($return): void
    {
        $this->verificationCodeModel->shouldReceive("getAttribute")->once()->with("expired_at")->andReturnSelf();

        $this->verificationCodeModel->shouldReceive("isPast")->once()->andReturn($return);
    }

    protected function ensureVerificationCodeRepositoryCallWhereWithVerifyId(): void
    {
        $this->verificationCodeRepository->shouldReceive("where")->once()->with("id", "verify-id")->andReturnSelf();
    }

    protected function ensureVerificationCodeRepositoryCallWhereWithType($type): void
    {
        $this->verificationCodeRepository->shouldReceive("where")->once()->with("type", $type)->andReturnSelf();
    }

    protected function ensureVerificationCodeRepositoryCallQuery(): void
    {
        $this->verificationCodeRepository->shouldReceive("query")->once()->andReturnSelf();
    }

    protected function ensureVerificationCodeRepositoryCallFirstAndReturn($return): void
    {
        $this->verificationCodeRepository->shouldReceive("first")->once()->andReturn($return);
    }

    protected function ensureVerificationCodeRepositoryCallStore($return): void
    {
        $this->verificationCodeRepository->shouldReceive("store")->once()->andReturn($return);
    }
}
