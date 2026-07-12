<?php

namespace Tests\Unit\API\Auth;

use App\Mail\RegisterVerifyCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegisterVerifyCodeMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_send_regstier_verify_code_mail(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'name' => 'Test User'
        ]);
        $verifyCode = 123456;

        $mailable = new RegisterVerifyCodeMail($verifyCode);
        Mail::to($user->email)->send($mailable);

        Mail::assertQueued(RegisterVerifyCodeMail::class, function ($mail) use ($verifyCode) {
            return $mail->verifyCode === $verifyCode;
        });
    }
}
