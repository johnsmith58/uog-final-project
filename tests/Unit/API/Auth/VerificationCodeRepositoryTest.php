<?php

namespace Tests\Unit\API\Auth;

use App\Enums\VerificationCodeTypeEnum;
use App\Http\Interfaces\Repositories\API\VerificationCodeRepositoryInterface;
use App\Http\Repositories\API\VerificationCodeRepository;
use App\Models\VerificationCode;
use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Contracts\Foundation\Application;
use Tests\CleanUpTrait;
use Mockery;

class VerificationCodeRepositoryTest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    private Application $appMock;
    private VerificationCode $modelMock;
    private VerificationCodeRepository $verificationCodeRepository;

    public function setUp(): void
    {
        $this->appMock = Mockery::mock(Application::class);
        $this->modelMock = Mockery::mock(VerificationCode::class);

        $this->setUpAppMockException();

        $this->verificationCodeRepository = new VerificationCodeRepository($this->appMock);
    }

    private function setUpAppMockException(): void
    {
        $this->appMock->shouldReceive("make")
            ->with(VerificationCode::class)
            ->andReturn($this->modelMock);
    }

    public function test_can_authrepository_can_initiate(): void
    {
        $this->assertInstanceOf(VerificationCodeRepositoryInterface::class, $this->verificationCodeRepository);
    }

    public function test_can_store_verfication_code(): void
    {
        $this->ensureModelCallFillWithDataAndSave();

        $data = [
            'user_id' => '67919865-157f-4f04-a195-c1894052e830',
            'code' => 111111,
            'type' => VerificationCodeTypeEnum::Register->value,
            'expired_at' => Carbon::now()->addMinutes(5)->toString()
        ];

        $result = $this->verificationCodeRepository->store($data);

        $this->assertInstanceOf(VerificationCode::class, $result);
        $this->assertEquals($this->modelMock, $result);
    }

    public function test_cannot_store_verfication_code_exception_error(): void
    {
        $this->expectException(Exception::class);

        $data = [
            'user_id' => '67919865-157f-4f04-a195-c1894052e830',
            'code' => 111111,
            'type' => VerificationCodeTypeEnum::Register->value,
            'expired_at' => Carbon::now()->addMinutes(5)->toString()
        ];

        $this->verificationCodeRepository->store($data);
    }

    protected function ensureModelCallFillWithDataAndSave(): void
    {
        $this->modelMock->shouldReceive('fill')->with([
            'user_id' => '67919865-157f-4f04-a195-c1894052e830',
            'code' => 111111,
            'type' => VerificationCodeTypeEnum::Register->value,
            'expired_at' => Carbon::now()->addMinutes(5)->toString()
        ])->andReturnSelf();

        $this->modelMock->shouldReceive('save')->once()->andReturn(new VerificationCode);
    }
}
