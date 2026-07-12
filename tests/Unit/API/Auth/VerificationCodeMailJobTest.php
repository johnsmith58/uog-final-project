<?php

namespace Tests\Unit\API\Auth;

use App\Enums\VerificationCodeTypeEnum;
use App\Jobs\VerificationCodeMailJob;
use App\Mail\PasswordResetVerifyCodeMail;
use App\Mail\RegisterVerifyCodeMail;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Tests\TestCase;


class VerificationCodeMailJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_send_register_verify_mail_exception_throw(): void
    {
        $this->expectException(Exception::class);

        $user = Mockery::mock(User::class);
        $verifyCode = 123456;
        $type = VerificationCodeTypeEnum::Register;

        dispatch(new VerificationCodeMailJob($user, $verifyCode, $type));
    }

    public function test_can_send_regsiter_verify_mail(): void
    {
        Mail::fake();

        $verifyAddress = "example@gmail.com";
        $verifyCode = 123456;
        $type = VerificationCodeTypeEnum::Register;

        dispatch(new VerificationCodeMailJob($verifyAddress, $verifyCode, $type));

        Mail::assertQueued(RegisterVerifyCodeMail::class, function ($mail) use ($verifyAddress, $verifyCode) {
            return $mail->verifyCode === $verifyCode;
        });
    }

    public function test_cannot_send_reset_password_verify_mail_exception_throw(): void
    {
        $this->expectException(Exception::class);

        $verifyAddress = "85236952841";
        $verifyCode = 123456;
        $type = VerificationCodeTypeEnum::ResetPassword;

        dispatch(new VerificationCodeMailJob($verifyAddress, $verifyCode, $type));
    }

    public function test_can_send_reset_password_verify_mail(): void
    {
        Mail::fake();

        $verifyAddress = "example@gmail.com";
        $verifyCode = 123456;
        $type = VerificationCodeTypeEnum::ResetPassword;

        dispatch(new VerificationCodeMailJob($verifyAddress, $verifyCode, $type));

        Mail::assertQueued(PasswordResetVerifyCodeMail::class, function ($mail) use ($verifyCode) {
            return $mail->verifyCode === $verifyCode;
        });
    }
}
