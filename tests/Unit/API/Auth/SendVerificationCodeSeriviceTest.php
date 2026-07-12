<?php

namespace Tests\Unit\API\Auth;

use App\Enums\VerificationCodeTypeEnum;
use App\Http\Services\API\SendVerificationCodeService;
use App\Jobs\VerificationCodeMailJob;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SendVerificationCodeSeriviceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_dispatches_register_verification_code_mail_job(): void
    {
        Queue::fake();

        $user = Mockery::mock(User::class);
        $code = 123456;
        $type = VerificationCodeTypeEnum::Register;

        $service = new SendVerificationCodeService();
        $service->sendVerificationCode($user, $code, $type);

        Queue::assertPushed(VerificationCodeMailJob::class, function ($job) use ($type) {
            return $job->type == $type;
        });
    }

    public function test_cannot_dispatches_register_verification_code_mail_job(): void
    {
        $this->expectException(Exception::class);

        $user = Mockery::mock(User::class);
        $code = 123456;
        $type = VerificationCodeTypeEnum::Register;

        $service = new SendVerificationCodeService();
        $service->sendVerificationCode($user, $code, $type);
    }

    public function test_can_dispatches_password_reset_verification_code_mail_job(): void
    {
        Queue::fake();

        $user = Mockery::mock(User::class);
        $code = 123456;
        $type = VerificationCodeTypeEnum::ResetPassword;

        $service = new SendVerificationCodeService();
        $service->sendVerificationCode($user, $code, $type);

        Queue::assertPushed(VerificationCodeMailJob::class, function ($job) use ($type) {
            return $job->type == $type;
        });
    }

    public function test_cannot_dispatches_password_reset_verification_code_mail_job(): void
    {
        $this->expectException(Exception::class);

        $user = Mockery::mock(User::class);
        $code = 123456;
        $type = VerificationCodeTypeEnum::ResetPassword;

        $service = new SendVerificationCodeService();
        $service->sendVerificationCode($user, $code, $type);
    }
}
