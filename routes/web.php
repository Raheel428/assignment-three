<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/projects');

Route::get('/projects', [ProjectController::class, 'index'])
    ->name('projects.index');

Route::get('/projects/{project}', [ProjectController::class, 'show'])
    ->whereNumber('project')
    ->name('projects.show');

Route::middleware('auth')->group(function () {
    Route::get('/projects/create',
        [ProjectController::class, 'create'])
        ->name('projects.create');

    Route::post('/projects',
        [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::get('/projects/{project}/edit',
        [ProjectController::class, 'edit'])
        ->whereNumber('project')
        ->middleware('can:update,project')
        ->name('projects.edit');

    Route::put('/projects/{project}',
        [ProjectController::class, 'update'])
        ->whereNumber('project')
        ->middleware('can:update,project')
        ->name('projects.update');

    Route::get('/projects/{project}/delete',
        [ProjectController::class, 'confirmDelete'])
        ->whereNumber('project')
        ->middleware('can:delete,project')
        ->name('projects.confirm-delete');

    Route::delete('/projects/{project}',
        [ProjectController::class, 'destroy'])
        ->whereNumber('project')
        ->middleware('can:delete,project')
        ->name('projects.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/register',
        [RegistrationController::class, 'create'])
        ->name('register');

    Route::post('/register',
        [RegistrationController::class, 'store'])
        ->middleware('throttle:5,1,registration')
        ->name('register.store');

    Route::get('/login', [SessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [SessionController::class, 'store'])
        ->middleware('throttle:5,1,login')
        ->name('login.store');
});

Route::post('/logout', [SessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
