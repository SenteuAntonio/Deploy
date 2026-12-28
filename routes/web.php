<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/home', function () {
        if (is_null(auth()->user()->two_factor_confirmed_at)) {
            return redirect()->route('admin.two-factor.setup');
        }

        return redirect()->route('admin.dashboard');
    })->name('home');

    Route::get('/admin/two-factor-setup', function () {
        return view('admin.two-factor-setup');
    })->name('admin.two-factor.setup');

    Route::middleware('admin.mfa')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Application management frontend.
        Route::get('/admin/applications', function () {
            return view('admin.applications.index');
        })->name('admin.applications.index');

        Route::get('/admin/applications/create', function () {
            return view('admin.applications.create');
        })->name('admin.applications.create');

        // Deployment target management.
        Route::get('/admin/deployment-targets', [
            \App\Http\Controllers\Admin\DeploymentTargetController::class,
            'index',
        ])->name('admin.deployment-targets.index');

        Route::get('/admin/deployment-targets/create', [
            \App\Http\Controllers\Admin\DeploymentTargetController::class,
            'create',
        ])->name('admin.deployment-targets.create');

        Route::post('/admin/deployment-targets', [
            \App\Http\Controllers\Admin\DeploymentTargetController::class,
            'store',
        ])->name('admin.deployment-targets.store');

    Route::post('/admin/deployment-targets/{deploymentTarget}/discover-fingerprint', [
        \App\Http\Controllers\Admin\DeploymentTargetController::class,
        'discoverFingerprint',
    ])->name('admin.deployment-targets.discover-fingerprint');

        Route::post('/admin/deployment-targets/{deploymentTarget}/approve-fingerprint', [
            \App\Http\Controllers\Admin\DeploymentTargetController::class,
            'approveFingerprint',
        ])->name('admin.deployment-targets.approve-fingerprint');

    });
});
