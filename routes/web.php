
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Manager\PropertyController;
use App\Http\Controllers\Manager\RequesterController;
use App\Http\Controllers\Requester\MaintenanceRequestController;
use App\Http\Controllers\Requester\DashboardController;
use App\Http\Controllers\Manager\MaintenanceRequestController as ManagerMaintenanceRequestController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Requester\MyMaintenanceRequestController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('properties', PropertyController::class)
            ->except(['show']);

        Route::get('/requesters', [RequesterController::class, 'index'])
            ->name('requesters.index');

        Route::get('/requesters/assign', [RequesterController::class, 'create'])
            ->name('requesters.create');

        Route::post('/requesters/assign', [RequesterController::class, 'store'])
            ->name('requesters.store');

        Route::delete(
                '/requesters/{requester}/properties/{property}',
                [RequesterController::class, 'destroy']
            )->name('requesters.destroy');

        Route::get('/maintenance-requests', [ManagerMaintenanceRequestController::class, 'index'])
            ->name('maintenance-requests.index');

        Route::get('/maintenance-requests/{maintenanceRequest}', [ManagerMaintenanceRequestController::class, 'show'])
            ->name('maintenance-requests.show');

});

Route::middleware(['auth', 'role:requester'])->group(function () {

    Route::get('/requester/dashboard', [DashboardController::class, 'index'])
    ->name('requester.dashboard');

    Route::get('/requester/maintenance-requests/create', [
        MaintenanceRequestController::class,
        'create'
    ])->name('requester.requests.create');

    Route::post('/requester/maintenance-requests', [
        MaintenanceRequestController::class,
        'store'
    ])->name('requester.requests.store');

    Route::get('/requester/my-requests', [
        MyMaintenanceRequestController::class,
        'index'
    ])->name('requester.requests.index');

});
