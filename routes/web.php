<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserLeadController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

// ------------------Admin-only routes--------------------------
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin dashboard
    Route::get('/dashboard', [LeadController::class, 'dashboard'])->name('dashboard');
    
    // User registration routes - only accessible by admin
    Route::get('/register', [RegisteredUserController::class, 'create'])
                ->name('register');  // Keeps simple name
    Route::post('/register', [RegisteredUserController::class, 'store']);
    
    Route::get('/realtors', [RegisteredUserController::class, 'index'])
        ->name('realtors.index');

    // Leads management routes
    Route::resource('leads', LeadController::class);

    //View All reports
    Route::get('/reports/{report}', [ReportController::class, 'adminIndex'])
    ->name('leads.reports');

});

// ---------------------User routes------------------
Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    // Realtor Dashboard
     Route::get('/dashboard', [UserLeadController::class, 'dashboard'])->name('dashboard');
    
    // Leads management routes
    Route::get('/leads', [UserLeadController::class, 'myLeads'])->name('leads.index');

    // Reports routes
    Route::prefix('leads/{lead}/reports')->group(function () {
        // Create report
        Route::get('/create', [ReportController::class, 'create'])
            ->name('user.reports.create');
        Route::post('/', [ReportController::class, 'store'])
            ->name('user.reports.store');
    });
    
    // View Assigned reports
    Route::get('/reports/{report}', [ReportController::class, 'show'])
        ->name('user.reports.show');
});

// For Both User/Admin
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
