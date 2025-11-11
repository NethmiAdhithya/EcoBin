<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('home');
});


// ===== PUBLIC ROUTES =====
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');


// ===== Authentication =====
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

// ===== Protected Routes =====
Route::middleware(['auth'])->group(function () {

    // ADMIN ROUTES - Using inline middleware
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::get('/manage-customers', [AdminController::class, 'manageCustomers'])
            ->name('admin.customers')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::get('/manage-workers', [AdminController::class, 'manageWorkers'])
            ->name('admin.workers')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::get('/route-planning', [AdminController::class, 'routePlanning'])
            ->name('admin.routePlanning')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::post('/assign-worker/{taskId}', [AdminController::class, 'assignWorker'])
            ->name('admin.assignWorker')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::post('/generate-routes', [AdminController::class, 'generateRoutes'])
            ->name('admin.generateRoutes')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::get('/reports', [AdminController::class, 'reports'])
            ->name('admin.reports')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');
        
        Route::get('/complains', [AdminController::class, 'viewComplains'])
            ->name('admin.complains')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');
        
        Route::post('/admin/complains/{complaintId}/assign', [AdminController::class, 'assignWorkerToComplaint'])->name('admin.assignWorkerToComplaint');

        Route::get('/admin/complains', [AdminController::class, 'viewComplains'])->name('admin.complains');

        Route::get('/policies', [AdminController::class, 'managePolicies'])
            ->name('admin.policies')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');
        Route::post('/policies', [AdminController::class, 'updatePolicies']) // To handle policy updates
            ->name('admin.policies.update')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::get('/feedbacks', [AdminController::class, 'viewFeedbacks'])
            ->name('admin.feedbacks')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::get('/settings', [AdminController::class, 'systemSettings'])
            ->name('admin.settings')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::put('/settings', [AdminController::class, 'updateSystemSettings'])
            ->name('admin.settings.update') // Give it a unique name
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

    // Worker CRUD Routes
        Route::get('/workers/create', [AdminController::class, 'createWorker'])
            ->name('admin.workers.create')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::post('/workers', [AdminController::class, 'storeWorker'])
            ->name('admin.workers.store')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::get('/workers/{worker}/edit', [AdminController::class, 'editWorker'])
            ->name('admin.workers.edit')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::put('/workers/{worker}', [AdminController::class, 'updateWorker'])
            ->name('admin.workers.update')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');
        
        Route::delete('/workers/{worker}', [AdminController::class, 'deleteWorker'])
            ->name('admin.workers.delete')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');

        Route::get('/workers/{worker}', [AdminController::class, 'viewWorker'])
            ->name('admin.workers.view')
            ->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin');
    });

        // CUSTOMER ROUTES
        Route::prefix('customer')
            ->middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':customer'])
            ->group(function () {

        Route::get('/dashboard', [CustomerController::class, 'dashboard'])
            ->name('customer.dashboard');

        Route::get('/my-requests', [CustomerController::class, 'myRequests'])
            ->name('customer.requests');

        Route::get('/request-collection', [CustomerController::class, 'requestCollection'])
            ->name('customer.request');

        Route::post('/request-collection', [CustomerController::class, 'storeRequest'])
            ->name('customer.request.store');

        Route::get('/keells-reward', [CustomerController::class, 'redeemKeellsReward'])->name('customer.keellsReward');
        
        Route::post('/keells-reward/redeem', [CustomerController::class, 'processKeellsRedemption'])->name('customer.processRedemption');

        Route::delete('/request/{id}/cancel', [CustomerController::class, 'cancelRequest'])
            ->name('customer.request.cancel');

        Route::get('/profile', [CustomerController::class, 'profile'])
            ->name('customer.profile');

        Route::put('/profile', [CustomerController::class, 'updateProfile'])
            ->name('customer.profile.update');

        // Optional routes (remove if not needed)
        Route::get('/collection-routes', [CustomerController::class, 'collectionRoutes'])
            ->name('customer.routes');

        Route::get('/reports', [CustomerController::class, 'reports'])
            ->name('customer.reports');

        Route::get('/complains', [CustomerController::class, 'submitComplain'])
            ->name('customer.complains');
            
        Route::post('/complains', [CustomerController::class, 'storeComplain'])
            ->name('customer.complains.store');

        Route::get('/policies', [CustomerController::class, 'termsAndConditions'])
            ->name('customer.policies');

        Route::get('/my-coins', [CustomerController::class, 'myCoins'])
            ->name('customer.myCoins');

        Route::get('/feedback', [CustomerController::class, 'sendFeedback'])
            ->name('customer.feedback');
        Route::post('/feedback', [CustomerController::class, 'storeFeedback'])
            ->name('customer.feedback.store');
    });

    // WORKER ROUTES
    Route::prefix('worker')
        ->middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':worker'])
        ->group(function () {
            
        Route::get('/dashboard', [WorkerController::class, 'dashboard'])
            ->name('worker.dashboard');

        Route::get('/my-tasks', [WorkerController::class, 'myTasks'])
            ->name('worker.tasks');

        Route::get('/route-map', [WorkerController::class, 'routeMap'])
            ->name('worker.routeMap');

        Route::get('/reports', [WorkerController::class, 'reports'])
            ->name('worker.reports');
        
        Route::get('/profile', [WorkerController::class, 'profile'])
            ->name('worker.profile'); 

        Route::put('/profile', [WorkerController::class, 'updateProfile'])
            ->name('worker.profile.update');

        Route::post('/tasks/{id}/complete', [WorkerController::class, 'markCompleted'])
            ->name('worker.tasks.complete');
    });

});