<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::namespace('Frontend')->middleware('maintenance')->group(function () {
    // Sign in / Sign up are disabled. Keep the route names so existing references
    // resolve, but redirect every attempt back to the home page.
    Route::namespace('Auth')->middleware(['mcamara', 'checkBan'])->prefix(LaravelLocalization::setLocale())->group(function () {
        Route::get('login', fn () => redirect()->route('index'))->name('login');
        Route::post('login', fn () => redirect()->route('index'));

        Route::get('register', fn () => redirect()->route('index'))->name('register');
        Route::post('register', fn () => redirect()->route('index'));

        Route::get('password/reset', fn () => redirect()->route('index'))->name('password.request');
        Route::post('password/email', fn () => redirect()->route('index'))->name('password.email');
        Route::get('password/reset/{token}', fn () => redirect()->route('index'))->name('password.reset');
        Route::post('password/reset', fn () => redirect()->route('index'))->name('password.update');

        // Email Verification Routes
        Route::middleware(['auth:web', 'demo'])->group(function () {
            Route::get('email/verify', 'VerificationController@show')->name('verification.notice');
            Route::post('email/verify/email/change', 'VerificationController@changeEmail')->name('change.email');
            Route::get('email/verify/{id}/{hash}', 'VerificationController@verify')->name('verification.verify');
            Route::post('email/resend', 'VerificationController@resend')->name('verification.resend');
        });
    });

    // Social Authentication Routes (disabled)
    Route::namespace('Auth')->group(function () {
        Route::get('auth/{provider}', fn () => redirect()->route('index'))->name('social.login');
        Route::get('auth/{provider}/callback', fn () => redirect()->route('index'))->name('social.callback');
    });

    Route::middleware(['mcamara', 'checkBan', 'auth:web', 'verified', 'demo'])->prefix(LaravelLocalization::setLocale())->group(function () {
        Route::get('/profile', "ProfileController@index")->name('profile');
        Route::post('/profile/update', "ProfileController@update")->name('profile.update');
        Route::post('/profile/password/update', "ProfileController@changePassword")->name('profile.password.update');
    });

    // Logout Route
    Route::namespace('Auth')->group(function () {
        Route::get('logout', 'LoginController@logout')->name('logout');
    });
});
