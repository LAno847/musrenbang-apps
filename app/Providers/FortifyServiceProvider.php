<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Auth\CustomUserProvider;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register custom user provider
        Auth::provider('custom', function ($app, array $config) {
            return new CustomUserProvider($app['hash'], $config['model']);
        });
        
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        // Custom login request validation
        $this->app->bind(LoginRequest::class, function ($app) {
            return new class extends LoginRequest {
                public function rules()
                {
                    // Jika ada NIK, tidak perlu email dan password
                    if ($this->filled('nik')) {
                        return [
                            'nik' => 'required|string',
                        ];
                    }
                    
                    // Jika login admin, perlu email dan password
                    return [
                        'email' => 'required|string|email',
                        'password' => 'required|string',
                    ];
                }
                
                public function messages()
                {
                    return [
                        'nik.required' => 'NIK harus diisi.',
                        'email.required' => 'Email harus diisi.',
                        'email.email' => 'Format email tidak valid.',
                        'password.required' => 'Password harus diisi.',
                    ];
                }
            };
        });

        // Custom authentication logic
        Fortify::authenticateUsing(function (Request $request) {
            // Login dengan NIK (tanpa password)
            if ($request->filled('nik') && !$request->filled('password')) {
                $user = User::where('nik', $request->nik)->first();
                
                if ($user) {
                    return $user;
                }
                
                return null;
            }
            
            // Login dengan email dan password (untuk admin)
            if ($request->filled('email') && $request->filled('password')) {
                $user = User::where('email', $request->email)
                    ->whereHas('roles', function($query) {
                        $query->where('name', 'admin');
                    })
                    ->first();
                
                if ($user && Hash::check($request->password, $user->password)) {
                    return $user;
                }
                
                return null;
            }
            
            return null;
        });
        
        // Custom login view
        Fortify::loginView(function () {
            return view('auth.login');
        });
        
        // Role-based redirect after login
        $this->app->singleton(
            \Laravel\Fortify\Contracts\LoginResponse::class,
            \App\Http\Responses\LoginResponse::class
        );

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input('email', $request->input('nik', ''))).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
