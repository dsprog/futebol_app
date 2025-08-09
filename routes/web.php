<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('t/{tenant:slug}')
    ->middleware(['auth','resolve.tenant','tenant.member'])
    ->group(function () {
        Route::get('/projects', [ProjectController::class, 'index']);
        Route::post('/projects', [ProjectController::class, 'store'])
            ->middleware('tenant.admin'); // só admins criam
        // Billing
        Route::get('/billing', [BillingController::class, 'show'])->middleware('tenant.admin');
        Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->middleware('tenant.admin');
    });
