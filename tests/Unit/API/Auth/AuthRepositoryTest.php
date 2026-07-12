<?php

namespace Tests\Unit\API\Auth;

use App\Http\Interfaces\Repositories\API\AuthRepositoryInterface;
use App\Http\Repositories\API\AuthRepository;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\CleanUpTrait;
use Tests\TestCase;
use Mockery;

class AuthRepositoryTest extends TestCase
{
    use CleanUpTrait;
    use RefreshDatabase;

    private Application $appMock;
    private User $modelMock;
    private AuthRepository $authRepository;

    public function setUp(): void
    {
        $this->appMock = Mockery::mock(Application::class);
        $this->modelMock = Mockery::mock(User::class);

        $this->setUpAppMockException();

        $this->authRepository = new AuthRepository($this->appMock);

        $this->ensureHashCallMake();
        $this->ensureModelMockCallWhere();
        $this->ensureModelMockCallOrWhere();
    }

    private function setUpAppMockException(): void
    {
        $this->appMock->shouldReceive("make")
            ->with(User::class)
            ->andReturn($this->modelMock);
    }

    public function test_can_authrepository_can_initiate(): void
    {
        $this->assertInstanceOf(AuthRepositoryInterface::class, $this->authRepository);
    }

    public function test_can_store_create_user(): void
    {
        $this->ensureModelMockCallFillAndSave();
        $this->modelMock->shouldReceive("update")->once();
        $data = [
            "name" => "Example User",
            "email" => "example@gmil.com",
            "phone_number" => "091111111",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "AF123456",
            "password" => "password"
        ];
        $result = $this->authRepository->store($data);

        $this->assertInstanceOf(User::class, $result);
    }

    public function test_cannot_store_create_user(): void
    {
        $this->expectException(Exception::class);
        $data = [
            "name" => "Example User",
            "email" => "example@gmil.com",
            "phone_number" => "091111111",
            "dob" => "2000/01/01",
            "gender" => "male",
            "identification_number" => "AF123456",
            "password" => "123456"
        ];
        $this->authRepository->store($data);
    }

    public function test_can_is_valid_login_correct_user_login(): void
    {
        $this->ensureHashCallCheckAndReturnTrue();
        $this->ensureModelMockCallFirstAndReturnClass(true);

        $result = $this->authRepository->isValidLogin([
            'user_login' => 'example@gmail.com',
            'password' => 'password'
        ]);
        $this->assertInstanceOf(User::class, $result);
    }

    public function test_cannot_is_valid_login_with_incorrect_user_login(): void
    {
        $this->ensureHashCallCheckAndReturnTrue();
        $this->ensureModelMockCallFirstAndReturnClass(false);

        $result = $this->authRepository->isValidLogin([
            'user_login' => 'example@gmail.com',
            'password' => 'password'
        ]);
        $this->assertFalse($result);
    }

    public function test_cannot_is_valid_login_with_incorrect_password(): void
    {
        $this->ensureHashCallCheckAndReturnFalse();
        $this->ensureModelMockCallFirstAndReturnClass(false);

        $result = $this->authRepository->isValidLogin([
            'user_login' => 'example@gmail.com',
            'password' => 'password'
        ]);
        $this->assertFalse($result);
    }

    public function test_can_find_user_with_email_or_phone_number(): void
    {
        $this->ensureModelMockCallFirstAndReturnClass(true);

        $result = $this->authRepository->findWithUserLogin('example@gmail.com');

        $this->assertInstanceOf(User::class, $result);
    }

    public function test_cannot_find_user_with_email_or_phone_number(): void
    {
        $this->ensureModelMockCallFirstAndReturnClass(false);

        $result = $this->authRepository->findWithUserLogin('example@gmail.com');

        $this->assertNull($result);
    }

    public function test_can_password_update(): void
    {
        $this->ensureHashCallMake();
        $this->ensureModelMockCallUpdateWithPasswordAndReturnTrue();

        $result = $this->authRepository->passwordUpdate($this->modelMock, 'password');

        $this->assertTrue($result);
    }

    public function test_cannot_password_update(): void
    {
        $this->expectException(Exception::class);

        $this->authRepository->passwordUpdate($this->modelMock, 'password');
    }

    public function test_can_update_verified(): void
    {
        $this->ensureModelMockCallUpdateWithTime();

        $this->authRepository->updateVerified($this->modelMock);

        $this->assertTrue(True);
    }

    public function test_cannot_update_verified(): void
    {
        $this->expectException(Exception::class);

        $this->authRepository->updateVerified($this->modelMock);
    }

    public function ensureModelMockCallUpdateWithTime(): void
    {
        $now = now();
        Carbon::setTestNow($now);

        $this->modelMock->shouldReceive('update')->once()->with(['email_verified_at' => $now])->andReturn(true);
    }

    protected function ensureModelMockCallUpdateWithPasswordAndReturnTrue(): void
    {
        $this->modelMock->shouldReceive('update')->once()->with(['password' => 'hashed_password'])->andReturnTrue();
    }

    protected function ensureHashCallCheckAndReturnFalse(): void
    {
        Hash::shouldReceive('check')->andReturnFalse();
    }

    protected function ensureModelMockCallFillAndSave(): void
    {
        $this->modelMock->shouldReceive("fill")->once()->andReturnSelf();
        $this->modelMock->shouldReceive("save")->once()->andReturnTrue();
    }

    protected function ensureHashCallMake(): void
    {
        Hash::shouldReceive('make')->with('password')->andReturn('hashed_password');
    }

    protected function ensureHashCallCheckAndReturnTrue(): void
    {
        Hash::shouldReceive('check')->andReturnTrue();
    }

    protected function ensureModelMockCallWhere(): void
    {
        $this->modelMock->shouldReceive('where')->with('email', 'example@gmail.com')->andReturnSelf();
    }

    protected function ensureModelMockCallOrWhere(): void
    {
        $this->modelMock->shouldReceive('orWhere')->with('phone_number', 'example@gmail.com')->andReturnSelf();
    }

    protected function ensureModelMockCallFirstAndReturnClass($isFalse): void
    {
        $this->modelMock->shouldReceive('first')->once()->andReturn($isFalse ? new User : null);
    }
}
