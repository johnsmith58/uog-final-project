<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
// use App\Models\Admin;
use App\Http\Controllers\Traits\LogsActivityTrait;
use App\Http\Responses\Admin\AdminLoginResponse;
use App\Models\Role;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    use LogsActivityTrait;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        Fortify::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        // Fortify::createUsersUsing(CreateNewUser::class);
        // Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        Fortify::authenticateUsing(function (Request $request) {
            if ($request->is('api/*')) {
                $user = User::where('username', $request->username)
                    ->where('is_active', true)
                    ->whereHas('roles', fn ($query) => $query->whereIn('name', Role::loginRoles()))
                    ->first();

                if ($user && Hash::check($request->password, $user->password)) {
                    return $user;
                }
            } else {

                // $guard = $request->guard ?? 'web';
                $guard = 'web';
                $credentials = $request->only(Fortify::username(), 'password');
                $authUser = User::where('username', $credentials['username'])->first();

                if ($authUser && Hash::check($request->password, $authUser->password)) {
                    if (! $authUser->is_active) {
                        $this->logger('Login', "[$authUser->username] logged in, unactivate", 'access', ['reason' => 'inactive'], false, null, null);
                        throw ValidationException::withMessages(['username' => 'Currrently your status inactive. Contact site administrator to make it active']);
                    }

                    if (! $authUser->hasAnyRole(Role::loginRoles())) {
                        $this->logger('Login', "[$authUser->username] login denied for role", 'access', ['reason' => 'role_not_allowed'], false, $authUser, null);
                        throw ValidationException::withMessages(['username' => 'This staff role does not have system login access.']);
                    }
                }
                if (Auth::guard($guard)->attempt($credentials, $request->filled('remember'))) {
                    $user = Auth::guard($guard)->user();
                    $this->logger('Login', "[$user->username] logged in", 'access', [], true, $user, null);

                    return $user;
                }
            }
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::loginView(function () {
            return view('auth.login');
        });
        Fortify::requestPasswordResetLinkView(function () {
            return view('auth.forgot-password');
        });

        Fortify::resetPasswordView(function (Request $request) {
            return view('auth.reset-password', ['request' => $request]);
        });

        $this->app->singleton(
            LoginResponse::class,
            AdminLoginResponse::class
        );
    }
}
